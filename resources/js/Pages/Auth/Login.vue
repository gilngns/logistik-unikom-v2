<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Toaster, toast } from 'vue-sonner'; 
import 'vue-sonner/style.css';

defineProps({
  canResetPassword: Boolean,
  status: String,
});

const form = useForm({
  username: '',
  password: '',
  remember: false,
});

const showPassword = ref(false);

const submit = () => {
  form.post(route('login'), {
    onSuccess: () => {
      toast.success('Login berhasil ✅'); 
    },
    onError: () => {
      toast.error('Username atau password salah ❌'); 
    },
    onFinish: () => form.reset('password'),
  });
};
</script>

<template>
  <Head title="Login | Perlengkapan UNIKOM" />
  <div class="min-h-screen flex">
    <!-- Kiri (Branding UNIKOM) -->
    <div
      class="hidden md:flex w-1/2 bg-gradient-to-br from-blue-900 via-blue-800 to-blue-700 items-center justify-center relative overflow-hidden">
      <!-- dekorasi -->
      <div class="absolute -top-20 -left-20 w-72 h-72 bg-blue-600 rounded-full opacity-20 blur-3xl"></div>
      <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-indigo-500 rounded-full opacity-20 blur-3xl"></div>

      <!-- konten -->
      <div class="text-center px-10 text-white z-10 flex flex-col items-center animate-fade-in">
        <div class="bg-white p-4 rounded-xl shadow-lg mb-6 transform hover:scale-105 transition duration-500">
          <img src="/logo_unikom.png" alt="UNIKOM" class="h-20 w-auto mx-auto" />
        </div>
        <h2 class="text-4xl font-extrabold leading-snug drop-shadow transition-all duration-500">
          Selamat Datang di <br /> Perlengkapan UNIKOM
        </h2>
        <p class="mt-4 text-lg text-blue-200 tracking-wide">Quality is Our Tradition ✨</p>
      </div>

      <!-- overlay -->
      <div class="absolute inset-0 bg-gradient-to-b from-blue-900/60 to-blue-800/80"></div>
    </div>

    <!-- Kanan (Form Login) -->
    <div class="w-full md:w-1/2 flex items-center justify-center bg-gray-50 px-6">
      <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-10 space-y-6 animate-slide-up">
        <div class="text-center mb-6">
          <h1 class="text-3xl font-bold text-blue-900">Login</h1>
          <p class="text-gray-500 text-sm mt-1">Gunakan username & password akun UNIKOM Anda</p>
        </div>

        <!-- Status -->
        <div v-if="status" class="mb-4 text-sm font-medium text-green-600 text-center">
          {{ status }}
        </div>

        <!-- Form -->
        <form @submit.prevent="submit" class="space-y-6">
          <!-- Username -->
          <div>
            <InputLabel for="username" value="Username" />
            <div class="relative mt-1">
              <span
                class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 transition-all duration-300">
                <!-- User Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5.121 17.804A9.004 9.004 0 0112 15c2.21 0 4.21.896 5.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </span>
              <input 
                id="username"
                v-model="form.username"
                type="text"
                required
                autofocus
                placeholder="Masukkan username"
                class="pl-10 block w-full text-gray-900 border border-blue-200 rounded-lg 
                      focus:ring-2 focus:ring-blue-600 focus:border-blue-600 
                      placeholder-gray-400 transition-all duration-300"
              />
            </div>
            <InputError class="mt-2" :message="form.errors.username" />
          </div>

          <!-- Password -->
          <div>
            <InputLabel for="password" value="Password" />
            <div class="relative mt-1">
              <!-- Lock Icon -->
              <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 11c1.657 0 3-1.343 3-3V5a3 3 0 10-6 0v3c0 1.657 1.343 3 3 3z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11h14v10H5z" />
                </svg>
              </span>

              <!-- Input Password -->
              <input id="password" v-model="form.password" :type="showPassword ? 'text' : 'password'" required
                placeholder="••••••••"
                class="pl-10 pr-10 block w-full border-gray-300 rounded-lg text-gray-700 focus:ring-blue-800 focus:border-blue-800 transition-all duration-300" />

              <!-- Eye Toggle -->
              <span
                class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer text-gray-400 hover:text-gray-600 transition duration-300"
                @click="showPassword = !showPassword">
                <!-- Open Eye -->
                <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                  viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <!-- Eye Slash -->
                <svg v-else xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.978 9.978 0 012.642-4.362M9.88 9.88a3 3 0 104.24 4.24" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
                </svg>
              </span>
            </div>
            <InputError class="mt-2" :message="form.errors.password" />
          </div>

          <!-- Remember me -->
          <div class="form-control">
            <label class="label cursor-pointer flex items-center gap-2 select-none">
              <input 
                type="checkbox" 
                v-model="form.remember" 
                class="checkbox checkbox-primary transition-transform duration-300 ease-in-out"
              />
              <span class="label-text text-gray-700">Remember me</span>
            </label>
          </div>

          <!-- Button -->
          <PrimaryButton
            class="w-full py-3 flex justify-center items-center gap-2 
                   bg-gradient-to-r from-blue-800 to-blue-600 
                   hover:from-blue-900 hover:to-blue-700 
                   text-white rounded-lg font-semibold 
                   shadow-md transform hover:scale-[1.02] 
                   transition-all duration-300 ease-in-out"
            :class="{ 'opacity-25': form.processing }" 
            :disabled="form.processing">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
            </svg>
            Log in
          </PrimaryButton>
        </form>

        <footer class="pt-6 text-center text-xs text-gray-400 border-t">
          © PTSI 2025 UNIKOM CodeLabs. All rights reserved.
        </footer>
      </div>
    </div>
  </div>
  <Toaster position="top-right" rich-colors />
</template>

<style>
@keyframes fade-in {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes slide-up {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in { animation: fade-in 0.8s ease-out; }
.animate-slide-up { animation: slide-up 0.8s ease-out; }

/* Smooth animasi checkbox */
.checkbox {
  transition: transform 0.2s ease-in-out, box-shadow 0.3s ease, background-color 0.2s;
}
.checkbox-primary:checked {
  background-color: #2563eb !important; /* langsung biru */
  border-color: #2563eb !important;
  transform: scale(1.1);
  box-shadow: 0 0 6px rgba(37, 99, 235, 0.6);
}

</style>
