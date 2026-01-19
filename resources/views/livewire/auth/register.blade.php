<div class="row h-100">
    <div class="col-lg-5 col-12">
        <div id="auth-left">

            {{-- LOGO --}}
            <div class="auth-logo">
                <a href="/">
                    <img src="/assets/compiled/svg/logo.svg" alt="Logo">
                </a>
            </div>

            {{-- TITLE --}}
            <h1 class="auth-title text-center">Register</h1>
            <p class="auth-subtitle mb-4 text-center">
                Already have an account?
                <a href="{{ route('login') }}" class="text-primary fw-bold">Sign in here</a>
            </p>

            {{-- FORM --}}
            <form wire:submit.prevent="register">

                {{-- NAME --}}
                <div class="form-group position-relative has-icon-left mb-3">
                    <input
                        type="text"
                        wire:model.lazy="name"
                        class="form-control form-control-xl"
                        placeholder="Full Name"
                        required
                    >
                    <div class="form-control-icon">
                        <i class="bi bi-person"></i>
                    </div>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div class="form-group position-relative has-icon-left mb-3">
                    <input
                        type="email"
                        wire:model.lazy="email"
                        class="form-control form-control-xl"
                        placeholder="Email Address"
                        required
                    >
                    <div class="form-control-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- WHATSAPP --}}
                <div class="form-group position-relative has-icon-left mb-3">
                    <input
                        type="text"
                        wire:model.lazy="whatsapp"
                        class="form-control form-control-xl"
                        placeholder="WhatsApp Number"
                        required
                    >
                    <div class="form-control-icon">
                        <i class="bi bi-phone"></i>
                    </div>
                    @error('whatsapp')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div class="form-group position-relative has-icon-left mb-3">
                    <input
                        type="password"
                        wire:model.lazy="password"
                        class="form-control form-control-xl"
                        placeholder="Password"
                        required
                    >
                    <div class="form-control-icon">
                        <i class="bi bi-lock"></i>
                    </div>
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- CONFIRM PASSWORD --}}
                <div class="form-group position-relative has-icon-left mb-4">
                    <input
                        type="password"
                        wire:model.lazy="passwordConfirmation"
                        class="form-control form-control-xl"
                        placeholder="Confirm Password"
                        required
                    >
                    <div class="form-control-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    @error('passwordConfirmation')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- BUTTON --}}
                <button
                    type="submit"
                    class="btn btn-primary btn-block btn-lg shadow-lg mt-4 w-100"
                >
                    Create Account
                </button>

            </form>

        </div>
    </div>

    {{-- RIGHT SECTION --}}
    <div class="col-lg-7 d-none d-lg-block">
        <div id="auth-right"></div>
    </div>
</div>
