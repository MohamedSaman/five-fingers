<div class="login-container">
    <style>
        .login-container {
            min-height: 100dvh;
            width: 100vw;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background:
                radial-gradient(900px 540px at 15% -10%, rgba(217, 180, 90, 0.16), transparent 62%),
                radial-gradient(800px 500px at 90% 110%, rgba(125, 211, 252, 0.08), transparent 60%),
                #09090c;
            overflow: hidden;
        }

        .background-image {
            position: absolute;
            inset: 0;
            background-image: url('/images/usn-login.png');
            background-size: cover;
            background-position: center;
            opacity: 0.16;
            filter: saturate(0.7) contrast(1.1);
            z-index: 0;
        }

        .login-form-overlay {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 430px;
            background: rgba(18, 19, 25, 0.86);
            backdrop-filter: blur(20px) saturate(140%);
            -webkit-backdrop-filter: blur(20px) saturate(140%);
            border: 1px solid rgba(217, 180, 90, 0.28);
            border-radius: 22px;
            padding: 36px 32px 30px;
            box-shadow: 0 1px 0 rgba(255, 255, 255, 0.05) inset, 0 28px 70px -20px rgba(0, 0, 0, 0.9);
        }

        .brand-logo-ring {
            width: 72px;
            height: 72px;
            border-radius: 18px;
            margin: 0 auto 14px;
            padding: 5px;
            background: radial-gradient(circle at 30% 30%, rgba(217, 180, 90, 0.25), rgba(0, 0, 0, 0.8));
            border: 1.5px solid rgba(217, 180, 90, 0.45);
            box-shadow: 0 12px 28px -8px rgba(217, 180, 90, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-logo-ring img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 13px;
        }

        .login-title {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #f7f5f0;
            text-align: center;
            margin-bottom: 2px;
        }

        .login-sub {
            font-size: 12px;
            color: #9b9ca7;
            text-align: center;
            letter-spacing: 0.04em;
            margin-bottom: 20px;
        }

        .module-switcher {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            padding: 5px;
            border-radius: 12px;
            background: #0f1015;
            border: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 22px;
        }

        .module-btn {
            height: 38px;
            border-radius: 9px;
            border: none;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
            color: #9b9ca7;
            background: transparent;
        }

        .module-btn:hover {
            color: #eeece6;
        }

        .module-btn.is-active {
            background: linear-gradient(135deg, #f7e5a8 0%, #d9b45a 46%, #a27f2f 100%);
            color: #141109;
            box-shadow: 0 6px 18px -6px rgba(217, 180, 90, 0.5);
        }

        .field-wrap {
            margin-bottom: 16px;
        }

        .field-label {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            color: #a9a8b2;
            margin-bottom: 6px;
            letter-spacing: 0.02em;
        }

        .input-icon-group {
            position: relative;
        }

        .input-icon-group > i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #6f707c;
            font-size: 15px;
            pointer-events: none;
        }

        .login-input {
            width: 100%;
            height: 44px;
            padding: 0 14px 0 40px;
            border-radius: 11px;
            background: #0f1015 !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            color: #eeece6 !important;
            font-size: 13.5px;
            transition: all 0.2s ease;
        }

        .login-input::placeholder {
            color: #636470;
        }

        .login-input:focus {
            outline: none;
            border-color: #d9b45a !important;
            box-shadow: 0 0 0 3px rgba(217, 180, 90, 0.15) !important;
        }

        .form-options {
            margin: 14px 0 20px;
            font-size: 12.5px;
        }

        .form-options .form-check-label {
            color: #a9a8b2 !important;
        }

        .form-check-input:checked {
            background-color: #d9b45a;
            border-color: #d9b45a;
        }

        .forgot-link {
            color: #d9b45a !important;
            text-decoration: none;
            font-weight: 600;
        }

        .forgot-link:hover {
            color: #f4dd9a !important;
            text-decoration: underline;
        }

        .login-btn {
            width: 100%;
            height: 44px;
            border-radius: 11px;
            background: linear-gradient(135deg, #f7e5a8 0%, #d9b45a 46%, #a27f2f 100%) !important;
            color: #141109 !important;
            font-weight: 800;
            font-size: 13.5px;
            letter-spacing: 0.02em;
            border: 1px solid rgba(255, 255, 255, 0.22) !important;
            box-shadow: 0 10px 26px -8px rgba(217, 180, 90, 0.5);
            transition: all 0.2s ease;
        }

        .login-btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.06);
        }

        .separator-line {
            height: 1px;
            background: rgba(255, 255, 255, 0.08);
            margin: 22px 0 16px;
        }

        .connect-section {
            text-align: center;
        }

        .connect-title {
            color: #6f707c;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            margin-bottom: 10px;
        }

        .connect-links {
            display: flex;
            gap: 12px;
            justify-content: center;
            align-items: center;
        }

        .connect-icon {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            color: #eeece6;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 16px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .connect-icon:hover {
            border-color: rgba(217, 180, 90, 0.45);
            color: #d9b45a;
            transform: translateY(-2px);
        }
    </style>

    <div class="background-image"></div>

    <div class="login-form-overlay">
        <div class="brand-logo-ring">
            <img src="{{ asset('images/five-fingers-logo.png') }}" alt="Five Fingers Logo">
        </div>
        <h1 class="login-title">FIVE FINGERS</h1>
        <p class="login-sub">Luxury Gem &amp; Jewellery Enterprise Suite</p>

        <!-- Module Switcher Tabs (Inventory vs Production) -->
        <div class="module-switcher" role="tablist" aria-label="Select Workspace">
            <button type="button"
                    wire:click="setModule('inventory')"
                    class="module-btn {{ $selectedModule === 'inventory' ? 'is-active' : '' }}">
                <i class="bi bi-box-seam"></i> Inventory &amp; POS
            </button>
            <button type="button"
                    wire:click="setModule('production')"
                    class="module-btn {{ $selectedModule === 'production' ? 'is-active' : '' }}">
                <i class="bi bi-gem"></i> Atelier Production
            </button>
        </div>

        <form wire:submit.prevent="login">
            <div class="field-wrap">
                <label class="field-label">Email Address</label>
                <div class="input-icon-group">
                    <i class="bi bi-envelope"></i>
                    <input type="email"
                        class="form-control login-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        wire:model="email"
                        placeholder="name@fivefingers.lk"
                        required
                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                </div>
                @error('email')
                <div class="invalid-feedback d-block mt-1" style="font-size:12px">{{ $message }}</div>
                @enderror
            </div>

            <div class="field-wrap">
                <label class="field-label">Password</label>
                <div class="input-icon-group">
                    <i class="bi bi-shield-lock"></i>
                    <input type="password"
                        class="form-control login-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                        wire:model="password"
                        placeholder="Enter your password"
                        required
                        aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
                </div>
                @error('password')
                <div class="invalid-feedback d-block mt-1" style="font-size:12px">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center form-options">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" wire:model="remember" id="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <a href="#" class="forgot-link">Forgot password?</a>
            </div>

            <button type="submit" class="btn login-btn">
                Sign In to {{ $selectedModule === 'production' ? 'Atelier Production' : 'Inventory & POS' }}
                <i class="bi bi-arrow-right ms-1"></i>
            </button>

            <div class="separator-line"></div>

            <div class="connect-section">
                <p class="connect-title">Support &amp; Assistance</p>
                <div class="connect-links">
                    <a href="mailto:contact@webxkey.com" class="connect-icon" title="Email Support">
                        <i class="bi bi-envelope-fill"></i>
                    </a>
                    <a href="https://api.whatsapp.com/send/?phone=94755299721&text=Hi%21+I%27m+interested+in+your+services.&type=phone_number&app_absent=0"
                       target="_blank"
                       class="connect-icon"
                       title="WhatsApp Support" rel="noopener noreferrer">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="/" class="small text-decoration-none" style="color:#9b9ca7;font-size:12px">
                    <i class="bi bi-arrow-left me-1"></i> Back to Online Storefront
                </a>
            </div>
        </form>
    </div>
</div>
