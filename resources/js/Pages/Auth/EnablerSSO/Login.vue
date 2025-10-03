<template>
    <Head title="EnablerSSO Login"></Head>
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
            Sign in
          </h1>
          <form @submit.prevent="login">
            <div class="space-y-5">
                <div>
                  <input
                    id="email"
                    name="email"
                    type="email"
                    v-model="form.email"
                    placeholder="Email"
                    class="form-input w-full rounded-lg border-gray-200 focus:outline-none transition-colors focus:border-none focus:ring-blue-500 focus:ring-2 hover:border-gray-200 px-4 py-3 shadow-sm hover:bg-white focus:bg-white"
                    autocomplete="off"
                    autofocus
                    required
                  />
                  <!-- <error-message name="username" class=" text-sm text-red-400  mt-2"></error-message> -->
                </div>

                <div>
                  <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Password"
                    v-model="form.password"
                    class="form-input w-full rounded-lg border-gray-200 transition-colors hover:border-gray-200 focus:ring-blue-500 focus:ring-2 px-4 py-3 shadow-sm hover:bg-white focus:bg-white"
                    required
                    />
                  <!-- <error-message name="password" class=" text-sm text-red-400  mt-2"></error-message> -->
                </div>
                <button
                  type="submit"
                  class="flex w-full items-center justify-center rounded-lg hover:bg-blue-600 bg-blue-500 py-3 focus:ring-2 focus:ring-offset-2 focus:ring-offset-blue-500 text-white"
                >
                  Sign in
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
                <div class="space-y-6">
                  <div class="flex items-center space-x-2">
                    <div class="flex gap-1">
                      <input type="checkbox" v-model="form.remember"  id="tc" name="remeber" class="form-checkbox h-5 w-5 rounded border-gray-200 bg-gray-100 text-blue-500 focus:border-blue-500" />
                      <!-- <input type="checkbox"  :value="true"  name="terms" v-model="form.enabled" class="form-checkbox h-5 w-5 rounded border-gray-200 bg-gray-100 text-blue-500 focus:border-blue-500 mr-1" /> -->
                      <div class="flex gap-2 items-center">
                      <label for="tc" class="text-sm text-gray-500 font-medium">Keep me signed in!  </label>

                      </div>
                  </div>

                  </div>
                  <p>
                    Need help with your

                    <Link  :href="route('enabler-sso.password.request', {to: usePage().props.workspace.sub, customer_id: usePage().props.workspace.customer_id})" class="text-blue-500 underline"
                      >password</Link>
                  </p>
                </div>
              </div>
          </form>
        </div>
      </div>
      <div
        class="relative py-6 mt-4 text-center sm:mx-auto mx-4 sm:max-w-2xl sm:w-full rounded-xl sm:rounded-2xl sm:px-10"
      >
        <h1 class="text-3xl font-semibold text-gray-900">
          New to our online services?
        </h1>
        <p class="text-base text-gray-500 mt-4">
          <Link href="#" class="text-blue-500 underline">Register here!</Link>
          to book online, manage and pay for shipments, and access a suite of
          products and services designed to simplify your supply chain.
        </p>
      </div>
    </main>
</template>


<script setup>
import { Head, Link, usePage, useForm } from '@inertiajs/vue3'
import AlertList from '@/Components/Alert/AlertList.vue'
import alert from '@/Composables/alert'


const form = useForm({
    email: 'rob@gmail.com',
    password: 'password',
    remember: false
})

const page = usePage()

const login = () => {
    let params = {
        to: page.props.workspace.sub,
        customer_id: page.props.workspace.customer_id
    }


    form
    .transform(data => ({
        ...data,
        remember: form.remember ? 'on' : ''
    }))
    .post(route('enabler-sso.process-signin', params)
    , {
        onError: () => {
            alert.add({message: form.errors[0]})
        },
        onFinish: () => {
            form.reset('password')
        },
    }
    )
}
</script>
