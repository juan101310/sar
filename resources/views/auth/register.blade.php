<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Sistema SAR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-gray-50 font-inter">
    <div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <!-- Logo y título -->
            <div class="flex justify-center mb-6">
                <div class="w-12 h-12 bg-black rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-plus text-white text-lg"></i>
                </div>
            </div>
            
            <h2 class="text-center text-3xl font-normal text-gray-900 mb-2">
                Crear cuenta en Sistema SAR
            </h2>
            <p class="text-center text-sm text-gray-600">
                Completa los datos para crear tu cuenta de líder
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-6 shadow-sm border border-gray-200 sm:rounded-lg sm:px-10">
                
                <!-- Mensajes de error -->
                <div id="error-alert" class="hidden mb-6 bg-red-50 border border-red-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-red-400 text-sm"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Error en el registro</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    <li>Por favor, corrige los errores indicados.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <form class="space-y-6" method="POST" action="{{ route('register') }}">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    
                    <!-- Campo Nombre -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nombre Completo
                        </label>
                        <div class="mt-1">
                            <input id="name" 
                                   name="name" 
                                   type="text" 
                                   autocomplete="name" 
                                   required 
                                   value="{{ old('name') }}"
                                   class="appearance-none block w-full px-3 py-3 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-black focus:border-black transition-colors sm:text-sm"
                                   placeholder="Tu nombre completo">
                        </div>
                    </div>

                    <!-- Campo Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Correo Electrónico
                        </label>
                        <div class="mt-1">
                            <input id="email" 
                                   name="email" 
                                   type="email" 
                                   autocomplete="email" 
                                   required 
                                   value="{{ old('email') }}"
                                   class="appearance-none block w-full px-3 py-3 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-black focus:border-black transition-colors sm:text-sm"
                                   placeholder="correo@empresa.com">
                        </div>
                    </div>

                    <!-- Campo Teléfono -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            Teléfono <span class="text-gray-500 text-xs">(opcional)</span>
                        </label>
                        <div class="mt-1">
                            <input id="phone" 
                                   name="phone" 
                                   type="tel" 
                                   autocomplete="tel" 
                                   value="{{ old('phone') }}"
                                   class="appearance-none block w-full px-3 py-3 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-black focus:border-black transition-colors sm:text-sm"
                                   placeholder="+57 300 123 4567">
                        </div>
                    </div>

                    <!-- Campo Contraseña -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Contraseña
                        </label>
                        <div class="mt-1 relative">
                            <input id="password" 
                                   name="password" 
                                   type="password" 
                                   autocomplete="new-password" 
                                   required
                                   class="appearance-none block w-full px-3 py-3 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-black focus:border-black transition-colors sm:text-sm pr-10"
                                   placeholder="••••••••••••">
                            <button type="button" 
                                    onclick="togglePassword('password')"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <i id="password-icon" class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Mínimo 8 caracteres</p>
                    </div>

                    <!-- Campo Confirmar Contraseña -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            Confirmar Contraseña
                        </label>
                        <div class="mt-1 relative">
                            <input id="password_confirmation" 
                                   name="password_confirmation" 
                                   type="password" 
                                   autocomplete="new-password" 
                                   required
                                   class="appearance-none block w-full px-3 py-3 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-black focus:border-black transition-colors sm:text-sm pr-10"
                                   placeholder="••••••••••••">
                            <button type="button" 
                                    onclick="togglePassword('password_confirmation')"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <i id="password_confirmation-icon" class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Términos y condiciones -->
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input id="terms" 
                                   name="terms" 
                                   type="checkbox" 
                                   required
                                   class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded">
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="terms" class="text-gray-700">
                                Acepto los 
                                <a href="#" class="text-black hover:underline font-medium">términos y condiciones</a> 
                                y la 
                                <a href="#" class="text-black hover:underline font-medium">política de privacidad</a>
                            </label>
                        </div>
                    </div>

                    <!-- Botón de envío -->
                    <div>
                        <button type="submit"
                                class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black transition-colors">
                            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                                <i class="fas fa-user-plus text-gray-300 group-hover:text-gray-200 text-sm"></i>
                            </span>
                            Crear Cuenta
                        </button>
                    </div>
                </form>

                <!-- Divider -->
                <div class="mt-6">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-white text-gray-500">¿Ya tienes cuenta?</span>
                        </div>
                    </div>
                </div>

                <!-- Link de login -->
                <div class="mt-6">
                    <a href="{{ route('login') }}" 
                       class="w-full flex justify-center py-3 px-4 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black transition-colors">
                        <span class="flex items-center">
                            <i class="fas fa-sign-in-alt text-gray-400 text-sm mr-2"></i>
                            Iniciar Sesión
                        </span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center">
            <p class="text-xs text-gray-500">
                Al crear una cuenta, aceptas los 
                <a href="#" class="text-black hover:underline">Términos de Servicio</a> 
                y la 
                <a href="#" class="text-black hover:underline">Política de Privacidad</a>
            </p>
            <p class="mt-2 text-xs text-gray-400">
                &copy; 2025 Sistema SAR. Todos los derechos reservados.
            </p>
        </div>
    </div>

    <script>
        // Función para mostrar/ocultar contraseña
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(inputId + '-icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Validación de contraseñas en tiempo real
        function validatePasswords() {
            const password = document.getElementById('password').value;
            const confirmation = document.getElementById('password_confirmation').value;
            const confirmationInput = document.getElementById('password_confirmation');
            
            if (confirmation.length > 0) {
                if (password === confirmation) {
                    confirmationInput.classList.remove('border-red-300');
                    confirmationInput.classList.add('border-green-300');
                } else {
                    confirmationInput.classList.remove('border-green-300');
                    confirmationInput.classList.add('border-red-300');
                }
            } else {
                confirmationInput.classList.remove('border-red-300', 'border-green-300');
            }
        }

        // Simulación de errores para demo
        function showError() {
            document.getElementById('error-alert').classList.remove('hidden');
        }

        // Efectos interactivos
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"], input[type="password"]');
            
            inputs.forEach(input => {
                // Efecto de focus suave
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-1px)';
                    this.parentElement.style.transition = 'transform 0.2s ease';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateY(0)';
                });
                
                // Validación visual en tiempo real
                input.addEventListener('input', function() {
                    if (this.value.length > 0) {
                        this.classList.remove('border-gray-300');
                        this.classList.add('border-gray-400');
                    } else {
                        this.classList.remove('border-gray-400');
                        this.classList.add('border-gray-300');
                    }
                });
            });

            // Validación de contraseñas
            document.getElementById('password').addEventListener('input', validatePasswords);
            document.getElementById('password_confirmation').addEventListener('input', validatePasswords);

            // Efecto de loading en el botón
            const submitBtn = document.querySelector('button[type="submit"]');
            submitBtn.addEventListener('click', function() {
                // Descomenta para mostrar estado de carga
                /*
                setTimeout(() => {
                    this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Creando cuenta...';
                    this.disabled = true;
                }, 100);
                */
            });

            // Validación del formulario antes del envío
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const password = document.getElementById('password').value;
                const confirmation = document.getElementById('password_confirmation').value;
                const terms = document.getElementById('terms').checked;
                
                if (password !== confirmation) {
                    e.preventDefault();
                    alert('Las contraseñas no coinciden');
                    return false;
                }
                
                if (!terms) {
                    e.preventDefault();
                    alert('Debes aceptar los términos y condiciones');
                    return false;
                }
            });
        });
    </script>
</body>
</html>