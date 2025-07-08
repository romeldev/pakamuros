<template>
    <v-menu
        v-model="menu.show"
        :position-x="menu.x"
        :position-y="menu.y"
        absolute
        offset-y
        >
        <v-list dense>
            <v-list-item @click="onCreate()">
                <v-list-item-title>Nuevo Registro</v-list-item-title>
            </v-list-item>
        </v-list>
    </v-menu>
</template>

<script>
export default {
    data() {
        return {
            menu: {
                show: false,
                x: 0,
                y: 0,
            },

            item: null, 
        }
    },

    methods: {
        open(data) {
            this.menu.show = false
            this.menu.x = data.x
            this.menu.y = data.y
            this.$nextTick(() => {
                this.menu.show = true
            })

            const {x, y, ...item} = data
            this.item = item
            // console.log('open Menu', item)
        },

        onCreate() {
            this.$emit('click:create', this.item)
            this.clearData()
        },

        clearData() {
            this.menu.show = false
            this.menu.x = 0
            this.menu.y = 0
            this.item = null
        },
    }
}
</script>

<style>

</style>
