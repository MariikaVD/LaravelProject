<x-layout title="Реєстрація">
    <div class="max-w-md mx-auto mt-10">
        <div class="card bg-base-200 shadow-xl">
            <div class="card-body">
                <h1 class="text-2xl font-bold text-center">Реєстрація</h1>

                @if ($errors->any())
                    <div class="alert alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <label class="form-control w-full">
                        <span class="label-text mb-2">Ім'я</span>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="input input-bordered w-full"
                            required
                        >
                    </label>

                    <label class="form-control w-full mt-4">
                        <span class="label-text mb-2">Електронна пошта</span>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="input input-bordered w-full"
                            required
                        >
                    </label>

                    <label class="form-control w-full mt-4">
                        <span class="label-text mb-2">Пароль</span>
                        <input
                            type="password"
                            name="password"
                            class="input input-bordered w-full"
                            required
                        >
                    </label>

                    <label class="form-control w-full mt-4">
                        <span class="label-text mb-2">Підтвердження пароля</span>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="input input-bordered w-full"
                            required
                        >
                    </label>

                    <button type="submit" class="btn btn-primary w-full mt-6">
                        Зареєструватися
                    </button>
                </form>

                <p class="text-center mt-3">
                    Уже маєте акаунт?
                    <a href="{{ route('login') }}" class="link link-primary">
                        Увійти
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
