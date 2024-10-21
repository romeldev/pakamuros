<template>
    <v-card outlined>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud()"
                title="Nuevo empleado"
                v-if="$canItem('Empleado', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
                    <v-btn  color="#107D42" dark small
                        @click="generateReport()"
                        title="Imprimir Reporte"
                    >
                        <v-icon small>mdi-microsoft-excel</v-icon>Exportar
                    </v-btn>


        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="12" md="6">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Buscar filtro"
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
                                    label="Filtro"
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

                <!-- <v-col cols="4" sm="2" md="2" class="text-left">
                    <v-checkbox dense outlined class="custom-checkbox"
                        label="Médicos"
                        :true-value="1"
                        :false-value="0"
                        v-model="form.SoloMedicos"
                        hide-details="auto"
                        :error="form.errors.has('SoloMedicos')"
                        :error-messages="form.errors.get('SoloMedicos')"
                        @change="getData()"
                    ></v-checkbox>
                </v-col> -->
                <v-col cols="4" sm="4" md="2" class="text-left mt-n3">
                    <v-switch
                        outlined inset
                        class="custom-checkbox"
                        label="Médicos"
                        :true-value="1"
                        :false-value="0"
                        v-model="form.SoloMedicos"
                        hide-details="auto"
                        :error="form.errors.has('SoloMedicos')"
                        :error-messages="form.errors.get('SoloMedicos')"
                        @change="getData()"
                    ></v-switch>
                </v-col>
                <v-col cols="2" sm="2" md="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
            </v-row>
            <v-row>
                <v-col cols="12" sm="12" md="12" class="mt-n5">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        :loading="loading"
                        class="mt-2 elevation-2 rounded"
                    >
                        <template v-slot:[`item.ApellidosNombres`]="{ item}">
                            {{ item.ApellidosNombres | capitalize }}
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
                                <v-list class="py-0" dense>
                                    <v-list-item @click="clickCrud('show', item)" v-if="$canItem('Empleado', 'Consultar')">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item)" v-if="$canItem('Empleado', 'Modificar')">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item)" v-if="$canItem('Empleado', 'Eliminar') && item.IdRol!==1">
                                        <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-delete</v-icon>
                                            Eliminar
                                        </v-list-item-title>
                                    </v-list-item>

                                </v-list>
                            </v-menu>
                        </template>
                    </v-data-table>
                </v-col>
                <v-col cols="12" sm="2" md="2">
                    <v-select dense outlined
                        v-model="itemsPerPage"
                        :items="[10, 25, 50, 100]"
                        label="Item por pagina"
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
            <div class="col-md-2">
                <v-select dense outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Item por pagina"
                    hide-details="auto"
                    @change="getData()"
                ></v-select>
            </div>
            <div class="col-md-10">
                <v-pagination class="mx-auto"
                    v-model="page"
                    :length="pageCount"
                    total-visible="7"
                    @input="getData(false)"
                ></v-pagination>
            </div>
        </v-card-actions> -->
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
                // BuscarTexto: '44477551', // oliva
                SoloMedicos: 0,
            }),

            filtros: [
                { text: 'N° Documento', value: 'NroDocumento' },
                { text: 'Apellidos', value: 'Apellidos' },
                { text: 'Nombres', value: 'Nombres' },
            ],

            headers: [
                // { text: 'C.Planilla', value: 'CodigoPlanilla' },
                { text: 'N° Documento', value: 'NroDocumento' },
                { text: 'Nombre', value: 'ApellidosNombres' },
                { text: 'Tipo Empleado', value: 'TipoEmpleado' },
                { text: 'Condición Trabajo', value: 'CondicionTrabajo' },
                { text: 'Activo', value: 'Activo', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            page: 1,
            itemsPerPage: 10,
            pageCount: 0,
        }
    },

    mounted() {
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
