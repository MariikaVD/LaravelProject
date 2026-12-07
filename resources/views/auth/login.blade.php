<x-layout title="Вхід">
    <div class="max-w-md mx-auto mt-10">
        <div class="card bg-base-200 shadow-xl">
            <div class="card-body">
                <h1 class="text-2xl font-bold text-center">Вхід</h1>

                @if ($errors->any())
                    <div class="alert alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <label class="form-control w-full">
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

                    <label class="label cursor-pointer justify-start gap-2 mt-3">
                        <input type="checkbox" name="remember" class="checkbox">
                        <span class="label-text">Запам'ятати мене</span>
                    </label>

                    <button type="submit" class="btn btn-primary w-full mt-4">
                        Увійти
                    </button>
                </form>

                <p class="text-center mt-3">
                    Немає акаунта?
                    <a href="{{ route('register') }}" class="link link-primary">
                        Зареєструватися
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
