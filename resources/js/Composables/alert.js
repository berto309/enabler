import { reactive } from "vue";


export default reactive({
    items:[

    ],

    add(message){
        this.items.unshift({
            key: Symbol(),
            ...message
        })
    },

    remove(index){
        this.items.splice(index,1)
    }
})
