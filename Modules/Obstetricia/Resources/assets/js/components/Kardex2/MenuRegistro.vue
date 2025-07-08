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

            item: {
                IdKardex: null,
                IdKardexFecha: null,
                IdKardexDetalle: null,
                Dosis: null,
            },

        }
    },

    methods: {
        open(data) {
            // console.log('open menu', data)
            this.menu.show = false
            this.menu.x = data.x
            this.menu.y = data.y
            this.item.IdKardex = data.IdKardex
            this.item.IdKardexFecha = data.IdKardexFecha
            this.item.IdKardexDetalle = data.IdKardexDetalle
            this.item.Dosis = data.Dosis
            this.$nextTick(() => {
                this.menu.show = true
            })
        },

        onCreate() {
            this.$emit('click:create', this.item)
            // this.clearData()
        },

        clearData() {
            this.menu.show = false
            this.menu.x = 0
            this.menu.y = 0
            this.item.IdKardex = null
            this.item.IdKardexFecha = null
            this.item.IdKardexDetalle = null
            this.item.Dosis = null
        },
    }
}
</script>

<style>

</style>
