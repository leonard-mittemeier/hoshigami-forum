<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Проверка бана
     */
    private function checkBanned()
    {
        if (auth()->check() && auth()->user()->isBanned()) {
            return redirect()->route('forum.index')->with('error', '❌ Ваш аккаунт заблокирован. Вы не можете редактировать профиль.');
        }
        return null;
    }

    public function edit()
    {
        // Проверка бана
        $banCheck = $this->checkBanned();
        if ($banCheck) return $banCheck;
        
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        // Проверка бана
        $banCheck = $this->checkBanned();
        if ($banCheck) return $banCheck;
        
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'current_password' => ['nullable', 'current_password'],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['new_password'])) {
            $user->password = Hash::make($validated['new_password']);
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', '✅ Профиль успешно обновлён!');
    }

    // ========== НОВЫЕ МЕТОДЫ ДЛЯ СМЕНЫ ИМЕНИ ==========

    /**
     * Показать форму смены имени
     */
    public function showChangeNameForm()
    {
        $user = auth()->user();
        $canChange = $user->canChangeName();
        $daysLeft = $user->daysUntilNameChange();
        $history = $user->nameChangeHistory()->take(10)->get();
        
        return view('profile.change-name', compact('user', 'canChange', 'daysLeft', 'history'));
    }

    /**
     * Выполнить смену имени
     */
    public function changeName(Request $request)
    {
        $user = auth()->user();
        
        // Проверка на возможность смены
        if (!$user->canChangeName()) {
            $daysLeft = $user->daysUntilNameChange();
            return back()->with('error', "Сменить имя можно не чаще 1 раза в 30 дней. Следующая смена доступна через {$daysLeft} дней.");
        }
        
        // Валидация
        $request->validate([
            'new_name' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[a-zA-Zа-яА-ЯёЁ0-9\s\-_]+$/u',
                Rule::unique('users', 'name')->ignore($user->id),
            ],
        ]);
        
        $newName = $request->new_name;
        $user->changeName($newName, $request->ip());
        
        return redirect()->route('profile.edit')->with('success', "Ваше имя успешно изменено на «{$newName}»!");
    }

    /**
     * Включить/выключить уведомления друзьям о смене имени
     */
    public function toggleNameNotify()
    {
        $user = auth()->user();
        $user->update(['notify_on_name_change' => !$user->notify_on_name_change]);
        
        $status = $user->notify_on_name_change ? 'включены' : 'отключены';
        return back()->with('success', "Уведомления друзьям о смене имени {$status}");
    }

    /**
     * Включить/выключить отображение старого имени в сообщениях
     */
    public function toggleShowOldName()
    {
        $user = auth()->user();
        $user->update(['show_old_name_in_posts' => !$user->show_old_name_in_posts]);
        
        $status = $user->show_old_name_in_posts ? 'включено' : 'отключено';
        return back()->with('success', "Отображение старого имени в сообщениях {$status}");
    }

    /**
     * Проверка доступности имени (AJAX)
     */
    public function checkName(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);
        
        $exists = \App\Models\User::where('name', $request->name)
            ->where('id', '!=', auth()->id())
            ->exists();
        
        return response()->json([
            'available' => !$exists,
            'message' => $exists ? 'Имя занято' : 'Имя доступно'
        ]);
    }

}