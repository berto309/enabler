<template>
    <Head title="Forgot Password"></Head>
    <main id="app" class="relative min-h-screen flex flex-col justify-center overflow-hidden py-6 sm:py-12">
        <AlertList></AlertList>
        <div class="absolute inset-0 bg-gray-200"></div>
        <div class="relative bg-white py-6 pt-10 pb-8  sm:shadow-xl sm:mx-auto mx-4  sm:max-w-lg  sm:w-full rounded-xl  sm:rounded-2xl sm:px-10">
            <div class="space-y-4 px-4 md:px-0 py-8 text-base leading-7 text-gray-600">
                <h1 class="flex items-center text-3xl font-semibold text-gray-900">Forgot Password?</h1>
                <p class="text-gray-500">
                     Please fill in your  registered email below and we will send you an email with instructionson on how to reset your password.
                </p>
                <form @submit.prevent="sendPasswordResetLink">
                    <div class="space-y-5">
                        <div>
                            <input type="email" v-model="form.email"  placeholder="Enter registered email" class="form-input w-full rounded-lg border-gray-200 transition-colors hover:border-gray-200 focus:ring-blue-500 focus:ring-2 px-4 py-3 shadow-sm hover:bg-white focus:bg-white" autocomplete="off" required/>
                            <error-message :message="form.errors.email"></error-message>
                        </div>

                        <button class="flex w-full items-center justify-center rounded-lg hover:bg-blue-600 bg-blue-500 py-3 focus:ring-2  focus:ring-offset-2 focus:ring-offset-blue-500 text-white">
                            Submit
                            <div class="absolute right-12"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                              </svg>
                              </div>
                        </button>

                    <div class="mt-4">
                        <Link  :href="route('enabler-sso.signin', {to: usePage().props.workspace.sub})" class="text-blue-500 underline"
                      >Back to login</Link>
                    </div>

                    </div>
                </form>
            </div>
        </div>
    </main>
</template>

<script setup>
import alert from '@/Composables/alert'
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import AlertList from '@/Components/Alert/AlertList.vue'
import ErrorMessage from '@/Components/ErrorMessage.vue'

const form = useForm({
    email: null,
})

const page = usePage()

let params = {
        to: page.props.workspace.sub,
        customer_id: page.props.workspace.customer_id
    }

    const sendPasswordResetLink = () => {
    let params = {
        to: page.props.workspace.sub,
        customer_id: page.props.workspace.customer_id
    }


    form.post(route('enabler-sso.password.email', params)
    , {
        onError: () => {
            alert.add({message: form.errors[0]})
        },
        onSuccess: () => {
           alert.add({message: page.props.flash.status})
        }
    }
    )
}
</script>
