<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255|unique:users,name',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        // --- Telegram уведомление ---
        try {
            $telegramToken = '8095678666:AAF1e7y0A6-Vp4c_0idN6AOh4RN4sLhCNmk';
            $chatId = '195880081';
            $message = "🆕 Новый пользователь:\nИмя: {$user->name}\nEmail: {$user->email}";
            
            Http::get("https://api.telegram.org/bot{$telegramToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $message
            ]);
        } catch (\Exception $e) {
            \Log::error('Telegram error: ' . $e->getMessage());
        }

        // --- YouGile интеграция ---
        try {
            $yougileKey = 'NRi81gZm4BXUaPcQfBfmZ0gummc0eNwRmEQt4dNfrOvJrto6vyGpGT18DXo4tKxw';
            $companyId = '2c1f16de-0e88-4501-9e76-0909d921f8a0';

            Http::withHeaders([
                'Authorization' => 'Bearer ' . $yougileKey,
                'Content-Type' => 'application/json'
            ])->post('https://yougile.com/api-v2/tasks', [
                'title' => 'Новый клиент: ' . $user->name,
                'description' => "Email: {$user->email}\nID в системе: {$user->id}"
            ]);
        } catch (\Exception $e) {
            \Log::error('YouGile error: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Пользователь создан',
            'user' => $user,
            'token' => $token
        ]);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Неверный email или пароль'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'user' => $user,
            'token' => $token
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Выход выполнен'
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => $request->user()
        ]);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'success' => true,
                'message' => 'Ссылка для сброса пароля отправлена на email'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Не удалось отправить ссылку. Проверьте email.'
        ], 400);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json([
                'success' => true,
                'message' => 'Пароль успешно изменён'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Недействительный токен или email'
        ], 400);
    }
}