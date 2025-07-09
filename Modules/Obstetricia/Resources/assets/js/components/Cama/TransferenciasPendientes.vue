<template>
    <v-dialog
        v-model="dialog"
        width="700"
        scrollable
        persistent
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card>
            <v-card-title>
                <v-btn @click="close()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
                <!-- <v-icon left>{{icon}}</v-icon> -->
                <span>{{title}}</span>

                <v-spacer></v-spacer>
                <!-- BuscarTexto / BuscarPor -->
                <v-text-field dense outlined
                    type="search"
                    placeholder="Buscar filtro"
                    v-model="form.BuscarTexto"
                    hide-details="auto"
                    :error="form.errors.has('BuscarTexto')"
                    :error-messages="form.errors.get('BuscarTexto')"
                    @search="getData()"
                    class="input-prepend"
                >
                    <template #prepend>
                        <div style="width: 150px;">
                            <v-select dense outlined
                                :items="filtros"
                                placeholder="Filtro"
                                v-model="form.BuscarPor"
                                hide-details="auto"
                                :error="form.errors.has('BuscarPor')"
                                :error-messages="form.errors.get('BuscarPor')"
                                @search="getData()"
                            ></v-select>
                        </div>
                    </template>
                </v-text-field>


                
            </v-card-title>

            <v-card-text class="pa-0">
                <v-data-table dense
                    :headers="headers"
                    :items="items"
                    disable-sort
                    :loading="loading"
                    disable-filtering
                    disable-pagination
                    hide-default-footer
                    mobile-breakpoint="0"
                >
                    <template v-slot:[`item.FechaHoraOcupacion`]="{ item }" >
                        {{ item.FechaHoraOcupacion | moment('DD/MM/YYYY HH:mm') }}
                    </template>
                    <template v-slot:[`item.Actions`]="{ item }" >
                        <v-btn icon title="Seleccionar" @click="selectItem(item)">
                            <v-icon>mdi-cursor-pointer</v-icon>
                        </v-btn>
                    </template>
                </v-data-table>
            </v-card-text>

            <v-card-actions>
                <div style="width: 120px;">
                    <v-select dense outlined
                        v-model="itemsPerPage"
                        :items="[10, 25, 50, 100]"
                        label="Item por pagina"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </div>
                <v-pagination class="mx-auto"
                    v-model="page"
                    :length="pageCount"
                    total-visible="7"
                    @input="getData(false)"
                ></v-pagination>
            </v-card-actions>
            
        </v-card>
    </v-dialog>
</template>

<script>
export default {

    props: {
        servicios: {
            type: Array,
            default: () => []
        },
    },

    data() {
        return {
            icon: 'mdi-swap-horizontal',
            title: 'Transferencias',
            dialog: false,
            loading: false,

            headers: [
                { text: '', value: 'Actions' },
                { text: 'DOCUMENTO', value: 'NroDocumento' },
                { text: 'HISTORIA', value: 'NroHistoria' },
                { text: 'CUENTA', value: 'IdCuenta' },
                { text: 'PACIENTE', value: 'Paciente' },
                // { text: 'PROCEDENCIA', value: 'ServicioEnvia' },
                { text: 'DESTINO', value: 'Servicio' },
                { text: 'FECHA', value: 'FechaHoraOcupacion' },
            ],

            filtros: [
                { text: 'Documento', value: 'NroDocumento' },
                { text: 'Historia', value: 'NroHistoria' },
                { text: 'Cuenta', value: 'IdCuenta' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                // { text: 'Servicio', value: 'ServicioEnvia' },
            ],

            form: new Form({
                BuscarPor: 'IdCuenta',
                BuscarTexto: null,
                IdServicio: null,
            }),

            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            items: [],
        }
    },

    mounted() {
        // this.getData()
    },

    methods: {
        open() {
            this.dialog = true
        },

        close() {
            this.page = 1
            this.pageCount = 0
            this.itemsPerPage = 10
            this.items = []

            this.dialog = false
        },

        selectItem(item){
            this.$emit('selected', item)
        },

        async getData(resetPage=true){
            if(resetPage) this.form.page = 1

            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                }
                const { data } = await this.form.get('/enfermeria/camas/transferencias-pendientes', {params})
                this.items = data.data
                this.pageCount = data.meta.last_page

            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'No se pudo obtener el listado de transferencias pendientes')
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
