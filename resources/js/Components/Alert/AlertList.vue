<template>
<TransitionGroup
tag="div"
enter-from-class="translate-x-full opacity-0"
enter-active-class="duration-500"
leave-active-class="duration-500"
leave-to-class="translate-x-full opacity-0"
class="fixed top-4 right-4 z-30 space-y-4 w-full max-w-xs">
<AlertListItem
v-for="item in alert.items"
:key="item.key"
:message="item.message"
@remove="removeAlert(i)"></AlertListItem>
</TransitionGroup>

</template>

<script setup>
import AlertListItem from '@/Components/Alert/AlertListItem.vue';
import { onUnmounted } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import alert from  "@/Composables/alert"


const page = usePage()

let removeFinishEventListener = router.on('finish', () => {

    if(page.props.flash.success){
        alert.add({  message: page.props.flash.success})
    }

    if(page.props.flash.error){
        alert.add({  message: page.props.flash.error})
    }

    if(page.props.flash.info){
        alert.add({  message: page.props.flash.info})
    }

    if(page.props.flash.message){
        alert.add({  message: page.props.flash.message})
    }

    if(page.props.alert){
        alert.add({  message: page.props.alert})
    }

    if(page.props.flash.status){
        alert.add({  message: page.props.flash.status})
    }
})


onUnmounted(() => removeFinishEventListener())


function removeAlert(index){
    alert.remove(index)
}
</script>
