<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card>
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}

                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="12" sm="12" md="6">
                        <v-autocomplete dense outlined clearable
                            :items="serviciosPorTipo"
                            label="Consultorio"
                            v-model="form.IdServicio"
                            hide-details="auto"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="6" sm="6" md="3">
                        <v-text-field dense outlined clearable
                            type="date"
                            label="Fecha Atencion"
                            v-model="form.FechaAtencion"
                            hide-details="auto"
                        ></v-text-field>
                    </v-col>

                    <v-col cols="6" sm="6" md="3">
                        <v-text-field dense outlined
                            label="Cuenta"
                            v-model="form.IdCuenta"
                            hide-details="auto"
                            class="custom-text-field"
                            append-outer-icon="mdi-magnify"
                            @click:append-outer="getData()"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" class="mb-2 mt-2">
                        <v-data-table dense
                            :headers="headers"
                            :items="items"
                            disable-sort
                            disable-filtering
                            disable-pagination
                            hide-default-footer
                            :loading="loading"
                        >
                            <template v-slot:[`item.FechaAtencion`]="{ item }" >
                                {{ item.FechaAtencion | moment('DD/MM/YYYY HH:mm') }}
                            </template>

                            <template v-slot:[`item.actions`]="{ item }" >
                                <v-btn icon @click="onSelect(item)"
                                    :loading="selecting===item.IdAtencion"
                                    :disabled="selecting!==-1"
                                >
                                    <v-icon>mdi-cursor-pointer</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                    </v-col>
                    <v-col cols="12" sm="2" md="2">
                        <v-select dense outlined
                            v-model="itemsPerPage"
                            :items="[10, 25, 50, 100]"
                            label="Ítems por página"
                            hide-details="auto"
                            @change="getData()"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" sm="10" md="10">
                        <v-pagination
                            v-model="page"
                            :length="pageCount"
                            total-visible="7"
                            @input="getData(false)"
                        ></v-pagination>
                    </v-col>
                </v-row>

            </v-card-text>
            <!-- <v-card-actions>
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
            </v-card-actions> -->
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'

export default {

    data() {
        return {
            icon: 'mdi-file-search-outline',
            title: 'SELECCIONAR ATENCIÓN',
            apiResource: '/sis/fuas/buscar/atenciones',
            dialog: false,
            loading: false,
            selecting: -1,

            form: new Form({
                FechaAtencion: null,
                IdCuenta: null,
                IdServicio: null,
            }),

            action: null,

            items: [],



            headers: [
                { text: '', value: 'actions', width: '50', align: 'center'  },
                { text: 'F. Atención', value: 'FechaAtencion', width: '100', align: 'center' },
                { text: 'Consultorio', value: 'ServicioIngreso' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'ID FUA', value: 'IdFua', align: 'center' },
            ],

            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios.sort((a, b) => a.text.localeCompare(b.text)),
        }),

        serviciosPorTipo() {
            return this.servicios.filter(x => x.IdTipoServicio==1)
        },
    },

    methods: {
        open(){
            this.form.clear()
            // this.form.reset()
            this.dialog = true
            // this.form.FechaAtencion = this.$moment().format('YYYY-MM-DD')
            // this.form.FechaAtencion = '2023-08-03'
            // this.form.IdServicio = 160 // CE CIRUGIA GENERAL 1 HGJ
            // this.getData()
        },

        close(){
            // this.form.clear()
            // this.form.reset()
            this.dialog = false
            this.action = null
        },

        async onSelect(item){
            const data = {
                IdAtenciones: [item.IdAtencion, '123456'],
            }
            this.$emit('selected', data)
            this.close()
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage
                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>


<style scoped>
    .custom-text.field >>> .v-input__append-inner {
        margin-top: 4px;
    }
</style>
