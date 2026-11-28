<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str; // Added for generating a temporary ID

class AIFitnessController extends Controller
{
    // 1. Endpoint for Flutter to start a workout
    public function startWorkout(Request $request)
    {
        // Validate OUTSIDE the try, so a 422 isn't turned into a 500
        $request->validate([
            'exercise' => 'required|string',
            'camera'   => 'nullable|string|in:front,back',
        ]);
    
        try {
            $user = Auth::user();
    
            $pythonBaseUrl = config('services.python_ai.url',   env('PYTHON_AI_URL',   'https://fitnesapp-ai.train7.com'));
            $pythonToken   = config('services.python_ai.token', env('PYTHON_AI_TOKEN', '1234567890'));
    
            \Log::info('AI start: calling python', [
                'url'    => $pythonBaseUrl,
                'user'   => $user?->id,
                'exercise' => $request->exercise,
            ]);
    
            $response = Http::withToken($pythonToken)
                ->timeout(15)              // never hang forever
                ->connectTimeout(5)
                ->post("{$pythonBaseUrl}/api/workout/start", [
                    'user_id'  => $user->id,
                    'exercise' => $request->exercise,
                    'camera'   => $request->camera ?? 'front',
                ]);
    
            if ($response->failed()) {
                \Log::error('AI start: python returned error', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                    'url'    => $pythonBaseUrl,
                ]);
    
                return response()->json([
                    'error'   => 'Failed to start AI engine',
                    'details' => $response->json() ?? $response->body(),
                ], 500);
            }
    
            $data = $response->json();
    
            return response()->json([
                'message'           => 'Workout started successfully',
                'session_id'        => $data['session_id'],
                'python_session_id' => $data['session_id'],
                'websocket_url'     => env('PYTHON_WS_URL', 'ws://fitnesapp-ai.train7.com')
                                       . "/ws/workout/{$data['session_id']}?token={$pythonToken}",
            ]);
    
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            // Python service unreachable / timed out / DNS / connection refused
            \Log::error('AI start: ConnectionException', [
                'message' => $e->getMessage(),
                'url'     => $pythonBaseUrl ?? null,
            ]);
    
            return response()->json([
                'error'   => 'Cannot reach AI engine',
                'message' => config('app.debug') ? $e->getMessage() : 'AI service unavailable',
            ], 502);
    
        } catch (\Throwable $e) {
            // Anything else — always log with trace
            \Log::error('AI start: unhandled exception', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile().':'.$e->getLine(),
                'trace'   => $e->getTraceAsString(),
                'user_id' => optional(Auth::user())->id,
            ]);
    
            return response()->json([
                'error'   => 'Server Error',
                'message' => config('app.debug') ? $e->getMessage() : 'Something went wrong',
            ], 500);
        }
    }

    // 2. Endpoint for Flutter to stop the workout
    public function stopWorkout(Request $request)
    {
        $request->validate([
            'python_session_id' => 'required|string'
        ]);

        // UPDATED: Fallback port changed to 8001
        $pythonBaseUrl = env('PYTHON_AI_URL', 'https://fitnesapp-ai.train7.com');
        $pythonToken = env('PYTHON_AI_TOKEN', '1234567890');

        // Tell Python to stop and give us the final summary
        $response = Http::withToken($pythonToken)->post("{$pythonBaseUrl}/api/workout/stop", [
            'session_id' => $request->python_session_id,
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Failed to stop AI engine'], 500);
        }

        $summary = $response->json();

        // Save the final results to Laravel DB (COMMENTED OUT FOR TESTING)
        // $session = Auth::user()->workoutSessions()->where('python_session_id', $request->python_session_id)->first();
        // if ($session) {
        //     $session->update([
        //         'ended_at' => now(),
        //         'duration_minutes' => $summary['duration'] / 60, // convert seconds to mins
        //         'reps' => $summary['reps'],
        //         'calories' => $summary['calories'],
        //         'score' => $summary['score'] ?? 0
        //     ]);
        // }

        return response()->json([
            'message' => 'Workout completed',
            'summary' => $summary
        ]);
    }

    // 3. Endpoint for Python to fetch Exercise Config
    public function getExerciseConfig($exercise)
    {
        // Python is calling Laravel to get the rules
        return response()->json([
            'exercise' => $exercise,
            'angles' => [
                'up' => 40,
                'down' => 160
            ],
            'side' => 'left',
            'thresholds' => []
        ]);
    }
}