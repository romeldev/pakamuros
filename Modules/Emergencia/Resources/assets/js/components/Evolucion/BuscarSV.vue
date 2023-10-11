<template>
    <v-dialog
        v-model="dialog"
        scrollable width="700"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pa-0">
                <v-data-table dense
                    :headers="headers"
                    :items="items"
                    disable-filtering
                    disable-pagination
                    disable-sort
                    hide-default-footer
                    :loading="loading"
                >
                    <template v-slot:[`item.Fecha`]="{ item }" >
                        {{ item.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                    </template>

                    <template v-slot:[`item.actions`]="{item, index}" >
                        <v-btn icon @click="$emit('select', item)" v-if="index==0? true: (item.IdEvolucion==null)">
                            <v-icon>mdi-cursor-pointer</v-icon>
                        </v-btn>

                        <!-- <v-chip small v-if="item.IdEvolucion!=null" class="info">
                            {{ item.IdEvolucion }}
                        </v-chip>
                        <v-chip small v-else @click="$emit('select', item)">
                            <v-icon small>mdi-cursor-pointer</v-icon>
                        </v-chip> -->
                    </template>
                </v-data-table>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'ENFERMERIA - SIGNOS VITALES',
            dialog: false,
            loading: false,
            form: new Form({

            }),

            items: [],

            headers: [
                { text: '', value: 'actions', align: 'center' },
                { text: 'ID', value: 'IdSignoVital' },
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Temp', value: 'Temp' },
                { text: 'Presion', value: 'Presion' },
                { text: 'Pulso', value: 'Pulso' },
                { text: 'Fc', value: 'Fc' },
                { text: 'Fr', value: 'Fr' },
                { text: 'Sato2', value: 'Sato2' },
                { text: 'Peso', value: 'Peso' },
                { text: 'Talla', value: 'Talla' },
                { text: 'Usuario', value: 'Usuario' },
            ],

        }
    },


    methods: {
        open(IdAtencion){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.getData(IdAtencion)
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.items = []
            this.dialog = false
        },

        async getData(IdAtencion) {
            if(!IdAtencion) return
            try {
                this.loading = true
                const params = {
                    IdAtencion: IdAtencion
                }
                const {data} = await this.form.get(`/enfermeria/signos-vitales`, {params})
                this.items = data.data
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
