<template>
    <Head title="EnablerSSO Reset My Password"></Head>
    <main
      class="relative min-h-screen flex flex-col justify-center overflow-hidden py-6 sm:pt-16">
    <AlertList></AlertList>

      <div class="absolute inset-0 bg-gray-50"></div>
      <div
        class="relative bg-white mt- pt-8 pb-8 sm:shadow-xl sm:mx-auto mx-4 sm:max-w-lg sm:w-full rounded-xl sm:rounded-2xl sm:px-10"
      >
        <div
          class="space-y-4 px-4 md:px-0 py-8 text-base leading-7 text-gray-600"
        >
          <h1 class="flex items-center text-3xl font-semibold text-gray-900">
            Reset Password
          </h1>
          <form @submit.prevent="resetPassword">
            <div class="space-y-5">
                <div>
                  <input
                    id="email"
                    name="email"
                    type="email"
                    v-model="form.email"
                    placeholder="Enter your registered email"
                    class="form-input w-full rounded-lg border-gray-200 focus:outline-none transition-colors focus:border-none focus:ring-blue-500 focus:ring-2 hover:border-gray-200 px-4 py-3 shadow-sm hover:bg-white focus:bg-white"
                    autocomplete="off"
                    autofocus
                    required
                  />
                  <error-message :message="form.errors.email"></error-message>
                </div>

                <div>
                  <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Enter new password"
                    v-model="form.password"
                    class="form-input w-full rounded-lg border-gray-200 transition-colors hover:border-gray-200 focus:ring-blue-500 focus:ring-2 px-4 py-3 shadow-sm hover:bg-white focus:bg-white"
                    required
                    />
                    <error-message :message="form.errors.password"></error-message>
                </div>
                <div>
                  <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    placeholder="Confirm password"
                    v-model="form.password_confirmation"
                    class="form-input w-full rounded-lg border-gray-200 transition-colors hover:border-gray-200 focus:ring-blue-500 focus:ring-2 px-4 py-3 shadow-sm hover:bg-white focus:bg-white"
                    required
                    />
                  <error-message :message="form.errors.password_confirmation"></error-message>
                </div>
                <button
                  type="submit"
                  class="flex w-full items-center justify-center rounded-lg hover:bg-blue-600 bg-blue-500 py-3 focus:ring-2 focus:ring-offset-2 focus:ring-offset-blue-500 text-white"
                >
                  Reset Password
                  <div class="absolute right-12">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke-width="1.5"
                      stroke="currentColor"
                      class="w-6 h-6"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"
                      />
                    </svg>
                  </div>
                </button>
              </div>
          </form>
        </div>
      </div>
    </main>
</template>


<script setup>
import { Head, usePage, useForm } from '@inertiajs/vue3'
import AlertList from '@/Components/Alert/AlertList.vue'
import ErrorMessage from '@/Components/ErrorMessage.vue'
import alert from '@/Composables/alert'


const props = defineProps({
    token: String,
    customer_id: Number,
    email: String
})

const page = usePage()
const form = useForm({
    email: props.email,
    password: null,
    password_confirmation: null,
    token: props.token
})

const resetPassword = () => {
    let params = {
        customer_id: props.customer_id
    }


    form.post(route('enabler-sso.password.update', params)
    , {
        onSuccess: () => {
            // alert.add({message: form.errors[0]})
            console.log(page.props.flash)
        }
    }
    )
}
</script>
