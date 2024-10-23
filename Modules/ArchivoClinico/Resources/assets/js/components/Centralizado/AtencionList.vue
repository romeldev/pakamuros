<template>
    <v-card outlined>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">

            <v-row class="pa-3">
                <v-col cols="12" sm="6" md="4">
                    <v-text-field
                        dense
                        clearable
                        outlined
                        type="date"
                        label="Fecha"
                        v-model="form.Fecha"
                        hide-details="auto"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-select
                        dense
                        clearable
                        outlined
                        :items="_tiposServicios"
                        label="Tipo de servicio"
                        v-model="form.IdTipoServicio"
                        hide-details="auto"
                        @change="changeTipoServicio()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-select
                        dense
                        clearable
                        outlined
                        :items="_servicios"
                        label="Servicio"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </v-col>

                <v-col cols="12" sm="6" md="4">
                    <v-select
                        dense
                        clearable
                        outlined
                        :items="filtros"
                        label="Buscar por"
                        v-model="form.BuscarPor"
                        hide-details="auto"
                        @keyup.enter="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-text-field
                        dense
                        clearable
                        outlined
                        :items="_tiposServicios"
                        :label="_labelBuscarTexto"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        @keyup.enter="getData()"
                        :disabled="!form.BuscarPor"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-select
                        dense
                        clearable
                        outlined
                        :items="estados"
                        label="Estado"
                        v-model="form.Estado"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-btn class="info" @click="getData" :loading="loading">
                        <v-icon left>mdi-magnify</v-icon>
                        BUSCAR
                    </v-btn>
                </v-col>
            </v-row>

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
                    {{ item.Fecha? $moment(item.Fecha).format('DD/MM/YYYY'): null }}
                </template>
                <template v-slot:[`item.TieneAlta`]="{ item }" >
                    <v-icon small color="success" v-if="item.TieneAlta">mdi-check</v-icon>
                </template>
                <template v-slot:[`item.Estado`]="{ item }" >
                    <v-chip small dark :color="item.Estado.color" label>{{ item.Estado.text }}</v-chip>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                                v-if="$canItem('Diagnosticos', 'Consultar') || $canItem('Diagnosticos', 'Modificar') || $canItem('Diagnosticos', 'Eliminar')"
                            >
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list class="py-0" dense>
                            <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('Diagnosticos', 'Consultar')">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <!-- <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('Diagnosticos', 'Modificar')">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('Diagnosticos', 'Eliminar')">
                                <v-list-item-title>Eliminar</v-list-item-title>
                            </v-list-item> -->
                        </v-list>
                    </v-menu>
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
</template>

<script>
import { mapState } from 'vuex'

export default {
    data() {
        return {
            icon: 'mdi-folder-account',
            title: 'REPOSITORIO CENTRAL',
            apiResource: '/central/atenciones',
            loading: false,

            headers: [
                { text: 'FECHA', value: 'Fecha', width: 120 },
                { text: 'CUENTA', value: 'IdCuenta', width: 80 },
                { text: 'T.SERVICIO', value: 'TipoServicio' },
                { text: 'SERVICIO', value: 'Servicio' },
                { text: 'HISTORIA', value: 'NumeroHistoria', width: 100 },
                { text: 'PACIENTE', value: 'ApellidosNombres' },
                { text: 'ESTADO', value: 'Estado' },
                { text: '', value: 'actions', width: 80, align: 'center' },
            ],

            form: new Form({
                // Fecha: this.$moment().format('YYYY-MM-DD'),
                Fecha: null,
                IdTipoServicio: 1,
                IdServicio: null,
                BuscarPor: 'IdCuenta',
                BuscarTexto: null,
                Estado: null,
            }),

            filtros: [
                { text: 'CUENTA', value: 'IdCuenta' },
                { text: 'N° HISTORIA', value: 'NroHistoria' },
                { text: 'N° ARCHIVO', value: 'NroArchivo' },
                { text: 'APELLIDOS', value: 'Apellidos' },
            ],

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            estados: [
                { value: 0, text: 'NINGUNO', color: 'grey' },
                { value: 1, text: 'REGISTRADO', color: 'blue lighten-1' },
                { value: 2, text: 'PROCESANDO', color: 'orange lighten-1' },
                { value: 3, text: 'COMPLETADO', color: 'green lighten-1' },
                { value: 4, text: 'FALLIDO', color: 'red lighten-1' },
            ],
        }
    },

    mounted() {
        this.getData()
    },

    computed: {
        ...mapState({
            tiposServicios: (state) => state.repo.maestras.tiposServicios,
            servicios: (state) => state.repo.maestras.servicios,
        }),

        _tiposServicios() {
            return this.tiposServicios.filter(x => [1,2,3].includes(x.value))
        },

        _servicios() {
            if(this.form.IdTipoServicio) {
                return this.servicios.filter(x => x.IdTipoServicio === this.form.IdTipoServicio)
            }else {
                return this.servicios
            }
        },

        _labelBuscarTexto() {
            const filtro = this.filtros.find(x => x.value == this.form.BuscarPor)
            return filtro?.text || null
        }
    },

    methods: {
        changeTipoServicio() {
            this.form.IdServicio = null
            this.getData()
        },


        clickCrud(action='create', item=null){
            this.$emit('click:crud',{action, item})
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data.map(item => {
                    let estado = this.estados.find(x => x.value === item.TramaJson?.Estado)
                    if(!estado) estado = this.estados.find(x => x.value === 0)
                    return {
                        ...item,
                        Estado: estado
                    }
                })
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdDiagnostico == item.IdDiagnostico)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdDiagnostico == item.IdDiagnostico)
                this.items.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style scoped>

</style>
