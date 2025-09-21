<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{  asset('assets-petugas/img/apple-icon.png')}}">
  <link rel="icon" href="{{ asset('img-asset/logo.png') }}">
  <title>Lelang-online | Register</title>
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
  
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            'inter': ['Inter', 'sans-serif'],
          },
          animation: {
            'fade-in': 'fadeIn 0.5s ease-in-out',
            'slide-up': 'slideUp 0.5s ease-out',
            'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
          },
          keyframes: {
            fadeIn: {
              '0%': { opacity: '0', transform: 'translateY(10px)' },
              '100%': { opacity: '1', transform: 'translateY(0)' },
            },
            slideUp: {
              '0%': { opacity: '0', transform: 'translateY(20px)' },
              '100%': { opacity: '1', transform: 'translateY(0)' },
            }
          }
        }
      }
    }
  </script>

  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
    
    .bg-grid {
      background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.05) 1px, transparent 0);
      background-size: 40px 40px;
    }

    .glass-effect {
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }

    .btn-loading::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 16px;
      height: 16px;
      margin: -8px 0 0 -8px;
      border: 2px solid transparent;
      border-top-color: currentColor;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    .password-strength {
      height: 4px;
      background: #e5e7eb;
      border-radius: 2px;
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .password-strength-fill {
      height: 100%;
      transition: all 0.3s ease;
      border-radius: 2px;
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 4px;
    }
    
    ::-webkit-scrollbar-track {
      background: transparent;
    }
    
    ::-webkit-scrollbar-thumb {
      background: rgba(255,255,255,0.2);
      border-radius: 2px;
    }
  </style>
</head>

<body class="min-h-screen bg-white relative overflow-x-hidden">
  
  <!-- Animated Background -->
  <div class="absolute inset-0 bg-grid opacity-10"></div>
  <div class="absolute top-0 -left-4 w-72 h-72 bg-slate-800 rounded-full mix-blend-multiply filter blur-xl opacity-15 animate-blob"></div>
  <div class="absolute top-0 -right-4 w-72 h-72 bg-slate-700 rounded-full mix-blend-multiply filter blur-xl opacity-15 animate-blob animation-delay-2000"></div>
  <div class="absolute -bottom-8 left-20 w-72 h-72 bg-black rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
  
  <!-- Main Container -->
  <div class="relative min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8">
    
    <!-- Register Card -->
    <div class="w-full max-w-lg space-y-8 animate-fade-in">

      <!-- Form Container -->
      <div class="bg-slate-800 rounded-2xl sm:rounded-3xl shadow-2xl border border-slate-700 p-6 sm:p-8 animate-slide-up">
        
        <div class="text-center mb-6">
          <h2 class="text-3xl font-extrabold text-white">Daftar Akun Anda</h2>
          <p class="mt-2 text-sm text-slate-400">Gabung ke lelang sekarang</p>
        </div>

        <!-- Register Form -->
        <form role="form" action="{{ route('auth.proses') }}" method="post" id="registerForm" class="space-y-4">
          @csrf
          
          <!-- Name Field -->
          <div class="space-y-2">
            <label for="nama" class="block text-sm font-medium text-white">Nama Lenglap</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i data-lucide="user" class="h-5 w-5 text-slate-400"></i>
              </div>
              <input 
                type="text" 
                id="nama"
                name="nama" 
                class="block w-full pl-11 pr-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 @error('nama') border-red-400 focus:ring-red-500 @enderror" 
                value="{{ old('nama') }}"
                placeholder="Masukkan nama lengkap"
                required
              >
            </div>
            @error('nama')
            <p class="text-sm text-red-400 flex items-center">
              <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
              {{ $message }}
            </p>
            @enderror
          </div>

          <!-- Username Field -->
          <div class="space-y-2">
            <label for="username" class="block text-sm font-medium text-white">Nama Panggilan</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i data-lucide="at-sign" class="h-5 w-5 text-slate-400"></i>
              </div>
              <input 
                type="text" 
                id="username"
                name="username" 
                class="block w-full pl-11 pr-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 @error('username') border-red-400 focus:ring-red-500 @enderror" 
                value="{{ old('username') }}"
                placeholder="Masukkan nama panggilan"
                required
              >
            </div>
            @error('username')
            <p class="text-sm text-red-400 flex items-center">
              <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
              {{ $message }}
            </p>
            @enderror
          </div>

          <!-- Email Field -->
          <div class="space-y-2">
            <label for="email" class="block text-sm font-medium text-white">Email</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i data-lucide="mail" class="h-5 w-5 text-slate-400"></i>
              </div>
              <input 
                type="email" 
                id="email"
                name="email" 
                class="block w-full pl-11 pr-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 @error('email') border-red-400 focus:ring-red-500 @enderror" 
                value="{{ old('email') }}"
                placeholder="Masukkan email"
                required
              >
            </div>
            @error('email')
            <p class="text-sm text-red-400 flex items-center">
              <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
              {{ $message }}
            </p>
            @enderror
          </div>

          <!-- Phone Field -->
          <div class="space-y-2">
            <label for="phone" class="block text-sm font-medium text-white">Nomor Hp</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i data-lucide="phone" class="h-5 w-5 text-slate-400"></i>
              </div>
              <input 
                type="tel" 
                id="phone"
                name="phone" 
                class="block w-full pl-11 pr-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 @error('phone') border-red-400 focus:ring-red-500 @enderror" 
                value="{{ old('phone') }}"
                placeholder="Masukkan nomor hp"
                required
              >
            </div>
            @error('phone')
            <p class="text-sm text-red-400 flex items-center">
              <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
              {{ $message }}
            </p>
            @enderror
          </div>

          <!-- Password Field -->
          <div class="space-y-2">
            <label for="password" class="block text-sm font-medium text-white">Kata Sandi</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i data-lucide="lock" class="h-5 w-5 text-slate-400"></i>
              </div>
              <input 
                type="password" 
                id="password"
                name="password" 
                class="block w-full pl-11 pr-12 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 @error('password') border-red-400 focus:ring-red-500 @enderror" 
                placeholder="Masukkan kata sandi"
                required
              >
              <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                <i data-lucide="eye" class="h-5 w-5 text-slate-400 hover:text-slate-600 transition-colors cursor-pointer" id="eyeIcon"></i>
              </button>
            </div>
            <!-- Password Strength Indicator -->
            <div class="space-y-1">
              <div class="password-strength">
                <div class="password-strength-fill bg-slate-300" id="passwordStrengthFill" style="width: 0%"></div>
              </div>
              <p class="text-xs text-slate-400" id="passwordStrengthText"></p>
            </div>
            @error('password')
            <p class="text-sm text-red-400 flex items-center">
              <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
              {{ $message }}
            </p>
            @enderror
          </div>

          <!-- Confirm Password Field -->
          <div class="space-y-2">
            <label for="password_confirmation" class="block text-sm font-medium text-white">Komfirmasi Kata Sandi</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i data-lucide="lock" class="h-5 w-5 text-slate-400"></i>
              </div>
              <input 
                type="password" 
                id="password_confirmation"
                name="password_confirmation" 
                class="block w-full pl-11 pr-12 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 @error('password_confirmation') border-red-400 focus:ring-red-500 @enderror" 
                placeholder="Masukkan konfirmasi kata sandi"
                required
              >
              <button type="button" id="toggleConfirmPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                <i data-lucide="eye" class="h-5 w-5 text-slate-400 hover:text-slate-600 transition-colors cursor-pointer" id="eyeIconConfirm"></i>
              </button>
            </div>
            <div id="passwordMatchIndicator" class="hidden">
              <p class="text-xs flex items-center" id="passwordMatchText">
                <i data-lucide="check" class="h-3 w-3 mr-1"></i>
                Kata Sandi cocok
              </p>
            </div>
            @error('password_confirmation')
            <p class="text-sm text-red-400 flex items-center">
              <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
              {{ $message }}
            </p>
            @enderror
          </div>

          <!-- Terms and Conditions -->
          {{-- <div class="flex items-start space-x-3">
            <input 
              id="terms" 
              name="terms" 
              type="checkbox" 
              class="mt-1 h-4 w-4 text-slate-800 focus:ring-slate-800 border-slate-300 rounded bg-white transition-colors"
              required
            >
            <label for="terms" class="text-sm text-slate-300 leading-5">
              I agree to the 
              <a href="#" class="text-white hover:text-slate-200 underline">Terms of Service</a> 
              and 
              <a href="#" class="text-white hover:text-slate-200 underline">Privacy Policy</a>
            </label>
          </div> --}}

          <!-- Submit Button -->
          <button 
            type="submit" 
            id="submitBtn"
            class="relative w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl text-sm font-semibold text-white bg-black hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black focus:ring-offset-slate-800 transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] shadow-lg shadow-black/25 disabled:opacity-50 disabled:cursor-not-allowed"
            disabled
          >
            <span id="btnText">Daftar</span>
          </button>
        </form>

        <!-- Login Link -->
        <div class="mt-6 text-center">
          <p class="text-sm text-slate-300">
            Sudah punya akun?
            <a href="{{ route('login.index') }}" class="font-medium text-white hover:text-slate-200 transition-colors ml-1">
              Masuk
            </a>
          </p>
        </div>
      </div>

      <!-- Footer -->
      <div class="text-center text-xs text-slate-500">
        <p>&copy; 2024 Lelang Online. All rights reserved.</p>
      </div>
    </div>
  </div>

  <script>
    // Initialize Lucide icons
    lucide.createIcons();

    // Password toggle functionality
    document.getElementById('togglePassword').addEventListener('click', function() {
      const passwordInput = document.getElementById('password');
      const eyeIcon = document.getElementById('eyeIcon');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.setAttribute('data-lucide', 'eye-off');
      } else {
        passwordInput.type = 'password';
        eyeIcon.setAttribute('data-lucide', 'eye');
      }
      lucide.createIcons();
    });

    // Confirm Password toggle functionality
    document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
      const confirmPasswordInput = document.getElementById('password_confirmation');
      const eyeIconConfirm = document.getElementById('eyeIconConfirm');
      
      if (confirmPasswordInput.type === 'password') {
        confirmPasswordInput.type = 'text';
        eyeIconConfirm.setAttribute('data-lucide', 'eye-off');
      } else {
        confirmPasswordInput.type = 'password';
        eyeIconConfirm.setAttribute('data-lucide', 'eye');
      }
      lucide.createIcons();
    });

    // Password strength checker
    function checkPasswordStrength(password) {
      let strength = 0;
      let feedback = [];

      // Length check
      if (password.length >= 8) strength += 25;
      else feedback.push('at least 8 characters');

      // Uppercase check
      if (/[A-Z]/.test(password)) strength += 25;
      else feedback.push('uppercase letter');

      // Lowercase check
      if (/[a-z]/.test(password)) strength += 25;
      else feedback.push('lowercase letter');

      // Number or symbol check
      if (/[\d\W]/.test(password)) strength += 25;
      else feedback.push('number or symbol');

      return { strength, feedback };
    }

    // Password strength indicator
    document.getElementById('password').addEventListener('input', function() {
      const password = this.value;
      const strengthFill = document.getElementById('passwordStrengthFill');
      const strengthText = document.getElementById('passwordStrengthText');
      
      const { strength, feedback } = checkPasswordStrength(password);
      
      strengthFill.style.width = strength + '%';
      
      if (strength <= 25) {
        strengthFill.className = 'password-strength-fill bg-red-500';
        strengthText.textContent = 'Kata sandi lemah';
        strengthText.className = 'text-xs text-red-400';
      } else if (strength <= 50) {
        strengthFill.className = 'password-strength-fill bg-yellow-500';
        strengthText.textContent = 'Kata sandi cukup';
        strengthText.className = 'text-xs text-yellow-400';
      } else if (strength <= 75) {
        strengthFill.className = 'password-strength-fill bg-blue-500';
        strengthText.textContent = 'Kata sandi baik';
        strengthText.className = 'text-xs text-blue-400';
      } else {
        strengthFill.className = 'password-strength-fill bg-green-500';
        strengthText.textContent = 'Kata sandi sangat kuat';
        strengthText.className = 'text-xs text-green-400';
      }


      checkPasswordMatch();
    });

    // Password match checker
    function checkPasswordMatch() {
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('password_confirmation').value;
      const indicator = document.getElementById('passwordMatchIndicator');
      const matchText = document.getElementById('passwordMatchText');
      const submitBtn = document.getElementById('submitBtn');
      // const termsCheckbox = document.getElementById('terms');

      if (confirmPassword && password) {
        indicator.classList.remove('hidden');
        
        if (password === confirmPassword) {
          matchText.innerHTML = '<i data-lucide="check" class="h-3 w-3 mr-1"></i>Kata Sandi cocok';
          matchText.className = 'text-xs flex items-center text-green-400';
        } else {
          matchText.innerHTML = '<i data-lucide="x" class="h-3 w-3 mr-1"></i>Passwords do not match';
          matchText.className = 'text-xs flex items-center text-red-400';
        }
        lucide.createIcons();
      } else {
        indicator.classList.add('hidden');
      }

      // Enable/disable submit button
      const passwordsMatch = password === confirmPassword && password.length > 0;
      // const termsAccepted = termsCheckbox.checked;
      
      // && termsAccepted
      if (passwordsMatch ) {
        submitBtn.disabled = false;
      } else {
        submitBtn.disabled = true;
      }
    }

    // Password confirmation checker
    document.getElementById('password_confirmation').addEventListener('input', checkPasswordMatch);

    // Terms checkbox checker
    // document.getElementById('terms').addEventListener('change', checkPasswordMatch);

    // Form submission with loading state
    document.getElementById('registerForm').addEventListener('submit', function(e) {
      const submitBtn = document.getElementById('submitBtn');
      const btnText = document.getElementById('btnText');
      
      submitBtn.classList.add('btn-loading', 'pointer-events-none');
      btnText.textContent = 'Creating Account...';
      submitBtn.style.paddingRight = '2.5rem';
    });

    // Enhanced form interactions
    document.querySelectorAll('input').forEach(input => {
      // Focus effects
      input.addEventListener('focus', function() {
        this.parentElement.classList.add('ring-2', 'ring-slate-800');
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.classList.remove('ring-2', 'ring-slate-800');
      });

      // Remove error states on input
      input.addEventListener('input', function() {
        if (this.classList.contains('border-red-400')) {
          this.classList.remove('border-red-400', 'focus:ring-red-500');
          this.classList.add('border-slate-300', 'focus:ring-slate-800');
          
          const errorMsg = this.closest('.space-y-2').querySelector('.text-red-400');
          if (errorMsg && !errorMsg.id) {
            errorMsg.remove();
          }
        }
      });
    });

    // Blob animation
    const style = document.createElement('style');
    style.textContent = `
      @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
      }
      .animate-blob {
        animation: blob 7s infinite;
      }
      .animation-delay-2000 {
        animation-delay: 2s;
      }
      .animation-delay-4000 {
        animation-delay: 4s;
      }
    `;
    document.head.appendChild(style);

    // Add some interactive feedback
    document.querySelectorAll('button').forEach(button => {
      button.addEventListener('click', function(e) {
        if (this.disabled) return;
        
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('absolute', 'bg-slate-800/20', 'rounded-full', 'animate-ping', 'pointer-events-none');
        
        this.style.position = 'relative';
        this.style.overflow = 'hidden';
        this.appendChild(ripple);
        
        setTimeout(() => {
          ripple.remove();
        }, 600);
      });
    });
  </script>
</body>

</html>