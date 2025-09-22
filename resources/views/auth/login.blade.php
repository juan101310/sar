<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema SAR</title>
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
                    <i class="fas fa-route text-white text-lg"></i>
                </div>
            </div>
            
            <h2 class="text-center text-3xl font-normal text-gray-900 mb-2">
                Inicia sesión en Sistema SAR
            </h2>
            <p class="text-center text-sm text-gray-600">
                Ingresa tus credenciales para continuar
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
                            <h3 class="text-sm font-medium text-red-800">Error de autenticación</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    <li>Las credenciales proporcionadas son incorrectas.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <form class="space-y-6" method="POST" action="{{ route('login') }}">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    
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

                    <!-- Campo Contraseña -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Contraseña
                        </label>
                        <div class="mt-1">
                            <input id="password" 
                                   name="password" 
                                   type="password" 
                                   autocomplete="current-password" 
                                   required
                                   class="appearance-none block w-full px-3 py-3 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-black focus:border-black transition-colors sm:text-sm"
                                   placeholder="••••••••••••">
                        </div>
                    </div>

                    <!-- Remember me y Forgot password -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember" 
                                   name="remember" 
                                   type="checkbox"
                                   class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded">
                            <label for="remember" class="ml-2 block text-sm text-gray-700">
                                Recordarme
                            </label>
                        </div>

                        <div class="text-sm">
                            <a href="#" class="text-gray-600 hover:text-black transition-colors">
                                ¿Olvidaste tu contraseña?
                            </a>
                        </div>
                    </div>

                    <!-- Botón de envío -->
                    <div>
                        <button type="submit"
                                class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black transition-colors">
                            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                                <i class="fas fa-sign-in-alt text-gray-300 group-hover:text-gray-200 text-sm"></i>
                            </span>
                            Iniciar Sesión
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
                            <span class="px-2 bg-white text-gray-500">¿No tienes cuenta?</span>
                        </div>
                    </div>
                </div>

                <!-- Link de registro -->
                <div class="mt-6">
                    <a href="{{ route('register') }}" 
                       class="w-full flex justify-center py-3 px-4 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black transition-colors">
                        <span class="flex items-center">
                            <i class="fas fa-user-plus text-gray-400 text-sm mr-2"></i>
                            Crear Nueva Cuenta
                        </span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center">
            <p class="text-xs text-gray-500">
                Al continuar, aceptas los 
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
        // Simulación de errores para demo
        // En producción, esto vendría del backend de Laravel
        function showError() {
            document.getElementById('error-alert').classList.remove('hidden');
        }

        // Efectos interactivos mejorados
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input[type="email"], input[type="password"]');
            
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

            // Efecto de loading en el botón (opcional)
            const submitBtn = document.querySelector('button[type="submit"]');
            submitBtn.addEventListener('click', function() {
                // Descomenta para mostrar estado de carga
                /*
                setTimeout(() => {
                    this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Iniciando sesión...';
                    this.disabled = true;
                }, 100);
                */
            });
        });
    </script>
</body>
</html>