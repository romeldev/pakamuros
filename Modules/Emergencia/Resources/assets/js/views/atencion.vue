<template>
    <div class="d-flex mt-2">
        <v-card
            width="300px"
            tile
        >
            <v-list dense>
            <v-subheader>{{title}} {{ IdAtencion }}</v-subheader>
            <v-list-item-group
                v-model="selectedItem"
                color="primary"
                no-action
            >
                <v-list-item
                    v-for="(item, i) in items"
                    :key="i"
                    :to="item.to"
                    router
                    exact
                >
                    <v-list-item-icon>
                        <v-icon v-text="item.icon"></v-icon>
                    </v-list-item-icon>
                    <v-list-item-content>
                        {{ item.to}}
                        <v-list-item-title v-text="item.text"></v-list-item-title>
                    </v-list-item-content>
                </v-list-item>
            </v-list-item-group>
            </v-list>
        </v-card>

        <v-card width="100%" tile class="ml-3" outlined>
            <router-view />
        </v-card>
    </div>
</template>

<script>
export default {
    data() {
        return {
            title: 'ATENCION',
            menus: [
                { text: 'ADMISION', path: 'admision', icon: 'mdi-file' },
                { text: 'TRIAJE', path: 'triaje', icon: 'mdi-stethoscope' },
                { text: 'CONSULTA', path: 'consulta', icon: 'mdi-clipboard-text-outline' },
                { text: 'EVOLUCION', path: 'evolucion', icon: 'mdi-chart-line-variant' },
                { text: 'ENFERMERIA', path: 'enfermeria', icon: 'mdi-bed' },
                { text: 'DERIVACION', path: 'derivacion', icon: 'mdi-swap-horizontal' },
            ],
            selectedItem: null,
            IdAtencion: this.$route.params.id,
        }
    },

    created() {
        console.log('IdAtencion', this.IdAtencion)
    },

    computed: {
        items() {
            return this.menus.map(menu => {
                return {
                    ...menu,
                    to: `/emergencia/atencion/${this.IdAtencion}/${menu.path}`
                }
            })
        }
    }
}
</script>

<style>

</style>
