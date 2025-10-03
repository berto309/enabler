<template>
    <div>
        <p>Welcome {{ page.props.auth.user.name }} to dashboard</p>
        <a
        class="text-blue-500 underline"
         :href="route('enabler-sso.logout', {customer_id: page.props.workspace.customer_id})" >Log out</a>
        <ul>
            <li v-for="post,i in posts" :key="i">{{ post.title }} - {{  post.created_at }}</li>
        </ul>
        <br/>
        <h1>Workspaces</h1>
        <ul>
            <li v-for="workspace,i in workspaces" :key="i">
                <a
                class="text-blue-500 underline"
                :href="`//${workspace.sub}.${page.props.app.domain}/dashboard`" >{{ workspace.name }}</a>
        </li>
        </ul>
    </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage()
const props = defineProps({
    posts: {
        type: Array,
        default: []
    },
    workspaces : {
        type: Array,
        default: []
    }
})
</script>
