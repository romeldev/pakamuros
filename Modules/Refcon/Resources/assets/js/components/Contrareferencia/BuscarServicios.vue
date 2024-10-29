<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="750"
    >
        <v-card>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="close()" dark fab x-small color="error">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-2">
                <v-row dense>
                    <v-col cols="12">
                            <v-text-field dense outlined
                                label="Buscar" clearable
                                v-model="search"
                                hide-details="auto"
                            ></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <v-data-table dense
                            :headers="headers"
                            :items="items"
                            :loading="loading"
                            :search.sync="search"
                            disable-sort
                            class="mt-2 elevation-2 rounded"
                        >
                            <template v-slot:[`item.select`]="{ item }" >
                                <v-btn icon @click="selectItem(item)" title="Seleccionar">
                                    <v-icon>mdi-cursor-pointer</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                    </v-col>
                </v-row>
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
                { text: 'Código', value: 'codUps', width: 100, align: 'center' },
                { text: 'Descripción', value: 'descripcion' },
            ],

            IdEstab: null,

            search: null,
            items: [],
        }
    },

    methods: {

        selectItem(item) {
            this.$emit('click:select', item)
            if(this.closeAfterSelect) this.close()
        },

        open(IdEstab=null){
            this.IdEstab = IdEstab
            this.dialog = true

            this.getData()
        },

        close() {
            this.IdEstab = null
            this.items = []
            this.dialog = false
        },

        async getData() {
            try {
                this.loading = true
                this.items = []
                const params = {
                    service: 'getServiciosPorEstab',
                    IdEstab: this.IdEstab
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
