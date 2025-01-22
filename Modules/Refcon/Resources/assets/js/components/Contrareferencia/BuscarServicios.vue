<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="700"
    >
        <v-card>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="close()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pa-0">

                <v-row no-gutters class="pa-3">
                    <v-col cols="12">
                        <div style="width: 250px">
                            <v-text-field dense outlined
                                placeholder="Buscar"
                                v-model="search"
                                hide-details="auto"
                            ></v-text-field>
                        </div>
                    </v-col>
                </v-row>

                <v-data-table
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    :search.sync="search"
                    mobile-breakpoint="0"
                >
                    <template v-slot:[`item.select`]="{ item }" >
                        <v-btn icon @click="selectItem(item)" title="Seleccionar">
                            <v-icon>mdi-cursor-pointer</v-icon>
                        </v-btn>
                    </template>
                </v-data-table>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {

    props: {
        closeAfterSelect: {
            type: Boolean,
            default: true,
        },
    },

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'Buscar Servicios (UPS)',
            loading: false,
            dialog: false,

            headers: [
                { text: '', value: 'select', width: 40 },
                { text: 'Codigo', value: 'codUps', width: 100, align: 'center' },
                { text: 'Descripcion', value: 'descripcion' },
            ],

            CodigoIpress: null,

            search: null,
            items: [],
        }
    },

    methods: {

        selectItem(item) {
            this.$emit('click:select', item)
            if(this.closeAfterSelect) this.close()
        },

        open(CodigoIpress=null){
            this.CodigoIpress = CodigoIpress
            this.dialog = true

            this.getData()
        },

        close() {
            this.CodigoIpress = null
            this.items = []
            this.dialog = false
        },

        async getData() {
            try {
                this.loading = true
                this.items = []
                const params = {
                    service: 'getServiciosPorEstab',
                    CodigoIpress: this.CodigoIpress
                }
                const { data } = await axios.get(`/refcon/common`, { params })

                if(data.success){
                    this.items = data.data
                }else {
                    this.$toast('warning', data.message)
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style>

</style>
