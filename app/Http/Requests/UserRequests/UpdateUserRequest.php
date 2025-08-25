<?php

namespace App\Http\Requests\UserRequests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = $this->user();

        $newUserRole = $this->input('role');
        return [
            'first_name' => 'sometimes|string|max:100',
            'last_name' => 'sometimes|string|max:100',
            'middle_name' => 'sometimes|string|max:100',
            'description' => 'sometimes|string|max:300',
            'email' => 'sometimes|email|unique:users,email,' . $this->user->id,
            'phone' => 'string|max:11',
            'password' => 'prohibited',
            'role' => $user->hasRole('superadmin') ? 'sometimes|in:superadmin,admin,operator' : 'prohibited',
            'company_id' => $this->companyRule($user, $newUserRole),
            'department' => 'sometimes|string|max:100',
        ];
    }

    protected function companyRule($user, $newUserRole): array
    {
        // Если создается superadmin — company_id не нужен
        if ($newUserRole === 'superadmin') {
            return ['prohibited'];
        }

        // Если текущий пользователь — админ, он может создавать только операторов своей компании
        if ($user->hasRole('admin')) {
            return ['prohibited']; // company_id будет подставлен программно из $user->company_id
        }

        // Если суперадмин создаёт админа или оператора — компания обязательна
        if ($user->hasRole('superadmin')) {
            return ['required', 'exists:companies,id'];
        }

        // Остальные — запрет
        return ['prohibited'];
    }
}
