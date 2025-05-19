<template>
    <v-card class="elevation-0">
        <v-card-title>
                    
                    <v-icon left>{{ icon }}</v-icon>{{ title }}
                    <v-spacer></v-spacer>
                    <!-- <v-btn class="mx-2" fab dark x-small color="primary" @click="getData">
                        <v-icon dark>
                            mdi-magnify
                        </v-icon>
                    </v-btn> -->
                    <v-btn color="primary" small @click="clickView()">
                        <v-icon left>mdi-magnify</v-icon>
                        Por Paciente
                    </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="12" sm="6" md="4" lg="4">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Buscar Filtro"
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
                
                <v-col cols="12" sm="5" md="2">
                    <v-select dense outlined
                        clearable
                        :items="_servicios"
                        label="Tipo Servicio"
                        v-model="form.IdTipoServicio"
                        hide-details
                        @change="getData()"
                    ></v-select>
                </v-col>

                <v-col cols="12" sm="4" md="2">
                    <v-text-field v-model="form.FechaDesde" type="date" clearable
                        value-format="yyyy-MM-dd" 
                        format="dd/MM/yyyy" 
                        label="Fecha Ingreso Inicio" 
                        hide-details dense
                        outlined
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="10" sm="4" md="2">
                    <v-text-field v-model="form.FechaHasta" type="date" clearable
                        value-format="yyyy-MM-dd" 
                        format="dd/MM/yyyy" 
                        label="Fecha Fin" 
                        hide-details 
                        dense
                        @keyup.enter="getData()"
                        outlined></v-text-field>
                </v-col>
                <v-col cols="2" sm="1" md="1" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12">
                    <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                        hide-default-footer :items-per-page="itemsPerPage" class="rounded elevation-2 mt-2 mb-2" density="compact">

                        <template v-slot:[`item.EstadoCuenta`]="{ item }" >
                            <v-chip x-small dark
                                :color="item.EstadoCuenta.Color"
                            >{{item.EstadoCuenta.Descripcion}}</v-chip>
                        </template>

                        <template v-slot:[`item.EstadoAtencion`]="{ item }" >
                            <v-chip x-small dark
                                :color="item.EstadoAtencion.Color"
                            >{{item.EstadoAtencion.Descripcion}}</v-chip>
                        </template>

                        <template v-slot:[`item.actions`]="{ item }">
                            <template>
                                <v-btn icon small @click="clickView(item.IdCuentaAtencion)">
                                    <!--v-icon small>mdi-cog</v-icon-->
                                    <v-icon size="24" color="success">mdi-eye</v-icon>
                                </v-btn>
                            </template>

                        </template>

                    </v-data-table>
                </v-col>
                <v-col cols="12" sm="2" md="2">
                    <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Ítems por página"
                    hide-details="auto" @change="getData()"></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="6"
                        @input="getData(false)"></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>
<script>
import { mapState } from 'vuex'
export default {
    data() {
        return {
            icon: "mdi-clipboard-account",
            title: "ESTADO DE CUENTA",
            loading: false,
            form: new Form({
                IdTipoServicio: null,
                BuscarPor: 'NroCuenta',
                BuscarTexto: null,
               
                FechaDesde: Moment().format("YYYY-MM-DD"),
                FechaHasta: Moment().format("YYYY-MM-DD"),       
            }),
            meta: {
                tipoFinanciador: [],       
                tipoConcepto:[],
            },

            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia Clínica', value: 'NroDocumento' },
                { text: 'N° Archivo', value: 'NroHistoriaClinica' },
                { text: 'Apellidos', value: 'ApellidosNombres' },
            ],

            headers: [
                { text: "N° Cuenta", value: "IdCuentaAtencion", align: "center" },
                { text: "Fecha Ingreso", value: "FechaIngreso", align: "center" },
                { text: "Paciente", value: "ApeNombres" },
                { text: "N° Archivo", value: "NroArchivo", align: "center" },
                { text: "N° Historia Clínica", value: "NroDocumento", align: "center" },
                { text: "Financiamiento", value: "FuenteFinanciamiento", align: "center" },
                { text: "Estado Cuenta", value: "EstadoCuenta", align: "center" },
                { text: 'Estado Atención', value: 'EstadoAtencion', align: 'center' },
                
                { text: "Consultorio Ingreso", value: "ServicioIngreso" },
                
                { text: "Fecha Egreso", value: "FechaEgreso", align: "center" },
                { text: "Fecha Nacimiento", value: "FechaNacimiento", align: "center" },
                { text: "Edad", value: "Edad", align: "center" },
                { text: "Acciones", value: "actions", width: 100, align: "center" },
            ],

            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],
        };
    },
    mounted() {
        this.getData()
    },

    computed: {
        ...mapState({
            tiposServicios: state => state.repo.maestras.tiposServicios,
        }),

        _servicios() {
            return this.tiposServicios.filter(servicio => [1,2,3].includes(servicio.IdTipoServicio))
        },

    },
    
    methods: {
        selected(pacienteId){
            this.form.pacienteId = pacienteId
        },
        clickView(cuenta=null) {
            this.$emit('click:view', {cuenta})
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {

                this.loading = true;
                const params = {
                ...this.form.data(),
                page: this.page,
                itemsPerPage: this.itemsPerPage,
                };
                const { data } = await this.form.get("/facturacion/estado-cuenta", {
                params,
                });
                this.items = data.data;
                this.totalItems = data.meta.total;        
                this.pageCount = data.meta.last_page;
            
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loading = false;
            }
        },

  },
}

</script>
<style scoped>
.input-prepend >>> .v-input__prepend-outer {
    margin-top: 0px !important;
}
</style>