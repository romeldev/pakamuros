<template>
    <v-card outlined>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>

            <v-spacer></v-spacer>
            <v-btn small icon class="ml-3"
                @click="generateReport()"
                title="Imprimir Reporte"
                color="green"
            >
                <v-icon>mdi-file-excel</v-icon>
            </v-btn>

            <v-btn small color="primary" class="ml-3"
                rounded
                @click="clickCrud()"
                title="Nuevo empleado"
                v-if="$canItem('Empleado', 'Agregar')"
            >
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
        </v-card-title>
        <!-- <v-divider class="ma-0"></v-divider> -->
        <v-card-text class="pa-0">

            <v-row class="mx-0">
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Buscar filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @keyup.enter="getData()"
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
                </v-col>
                <v-col cols="12" sm="3">
                    <v-checkbox dense outlined class="custom-checkbox"
                        label="Solo médicos"
                        :true-value="1"
                        :false-value="0"
                        v-model="form.SoloMedicos"
                        hide-details="auto"
                        :error="form.errors.has('SoloMedicos')"
                        :error-messages="form.errors.get('SoloMedicos')"
                        @change="getData()"
                    ></v-checkbox>
                </v-col>
                <v-col cols="12" md="3">
                    <v-autocomplete label="Nivel de Área"
                        :items="meta.TipoArea"
                        item-value="IdTipoArea"
                        item-text="Descripcion"
                        v-model="form.NivelArea"
                        hide-details dense outlined
                        clearable @change="getData()"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12" md="3">
                    <v-autocomplete label="Área Específica"
                        :items="meta.AreaTrabajo"
                        item-value="IdNodo"
                        item-text="Descripcion"
                        v-model="form.EspecificaArea"
                        hide-details dense outlined
                        clearable @change="getData()"
                        return-object
                    ></v-autocomplete>
                </v-col>
            </v-row>

            <v-data-table
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.ApellidosNombres`]="{ item}">
                    {{ item.ApellidosNombres | capitalize }}
                </template>
                <!-- Slot para mostrar las áreas de trabajo -->
                <template v-slot:[`item.AreasTrabajo`]="{ item }">
                    <div v-for="lugar in item.LugaresTrabajo" :key="lugar.IdNodo">
                        <strong>{{ lugar.TipoArea }}</strong>: {{ lugar.NombreArea }}
                    </div>
                </template>
                <template v-slot:[`item.Activo`]="{ item }" >
                    <v-icon small v-if="item.Activo" color="success">mdi-check</v-icon>
                    <v-icon small v-else color="error">mdi-cancel</v-icon>
                </template>
                <template v-slot:[`item.actions`]="{ item }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                                v-if="$canItem('Empleado', 'Consultar') || $canItem('Empleado', 'Modificar') || $canItem('Empleado', 'Eliminar')"
                            >
                                 <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list class="py-0">
                            <v-list-item @click="clickCrud('show', item)" v-if="$canItem('Empleado', 'Consultar')">
                                <v-list-item-title>
                                    <v-icon left>mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item)" v-if="$canItem('Empleado', 'Modificar')">
                                <v-list-item-title>
                                    <v-icon left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item)" v-if="$canItem('Empleado', 'Eliminar') && item.IdRol!==1">
                                <v-list-item-title>
                                    <v-icon left>mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>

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
export default {
    data() {
        return {
            icon: 'mdi-account-group',
            title: 'EMPLEADOS',
            loading: false,
            apiResource: '/common/seguridad/empleados',

           form: new Form({
                BuscarPor: 'NroDocumento',
                BuscarTexto: null,
                NivelArea: null,
                EspecificaArea: null,
                // BuscarTexto: '44477551', // oliva
                SoloMedicos: 0,
            }),

            filtros: [
                { text: 'N° Documento', value: 'NroDocumento' },
                { text: 'Apellidos', value: 'Apellidos' },
                { text: 'Nombres', value: 'Nombres' },
            ],
            meta:{
                TipoArea:[],
                AreaTrabajo:[],
            },

            headers: [
                // { text: 'C.Planilla', value: 'CodigoPlanilla' },
                { text: 'Documento', value: 'NroDocumento' },
                { text: 'Nombre', value: 'ApellidosNombres' },
                { text: 'Tipo Empleado', value: 'TipoEmpleado' },
                { text: 'Condición Trabajo', value: 'CondicionTrabajo' },
                // { text: 'Área de Trabajo', value: 'NombreAreaTrabajo', align: 'center' },
                { text: 'Áreas de Trabajo', value: 'AreasTrabajo', align: 'center' },
                { text: 'Activo', value: 'Activo', align: 'center' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            page: 1,
            itemsPerPage: 10,
            pageCount: 0,
        }
    },

    mounted() {
        if (!this.loadedMeta) this.getMeta();
        this.getData()
    },

    methods: {
        generateReport() {
            window.open(`/common/seguridad/empleados/reporte/general`,'_blank');
        },

        clickCrud(action='create', item=null) {
            this.$emit('click:crud', {action, item})
        },

        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdEmpleado==item.IdEmpleado)
                this.items.splice(index, 1, item)
            }else{
                this.getData()
            }
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1

            // Asegúrate de que form.EspecificaArea solo contenga el valor de IdNodo
            if (this.form.EspecificaArea && this.form.EspecificaArea.IdNodo) {
                this.form.EspecificaArea = this.form.EspecificaArea.IdNodo;
            }

            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                }
                const { data } = await axios.get(this.apiResource, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al consultar el listado')
            } finally {
                this.loading = false
            }
        },
        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaEmpleadoForm',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data
                // this.filteredAreas = this.meta.AreaTrabajo
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }

    .custom-checkbox >>> .v-label {
        /* padding-bottom: 0 !important; */

        margin-bottom: 0px !important;
    }
</style>
