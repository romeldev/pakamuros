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
                <!--v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        type="number"
                        placeholder="ID"
                        label="ID"
                        v-model="form.IdFuenteFinanciamiento"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col-->
                <v-col cols="12" sm="5" md="2">
                    <v-select dense outlined
                        clearable
                        :items="tipoServicio"
                        label="Tipo Servicio"
                        v-model="form.tipoServicio"
                        hide-details
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="7" md="3">
                    <CBuscadorPaciente 
                    @selected="selected"
                    />
                </v-col>
                <v-col cols="12" sm="4" md="3">
                    <v-text-field v-model="form.fechaDesde" type="date" clearable
                        value-format="yyyy-MM-dd" 
                        format="dd/MM/yyyy" 
                        label="Fecha Ingreso Inicio" 
                        hide-details dense
                        outlined
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="10" sm="4" md="3">
                    <v-text-field v-model="form.fechaHasta" type="date" clearable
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
import CBuscadorPaciente from '../../../../../../../resources/js/components/common/CBuscadorPaciente.vue';

export default {
    data() {
        return {
            icon: "mdi-clipboard-account",
            title: "Estado de Cuenta",
            loading: false,
            form: new Form({
                
                pacienteId: null,
                tipoServicio: 'H',
               
                fechaDesde: Moment().format("YYYY-MM-DD"),
                fechaHasta: Moment().format("YYYY-MM-DD"),       
            }),
            meta: {
                tipoFinanciador: [],       
                tipoConcepto:[],
            },

            headers: [
                { text: "N° Cuenta", value: "IdCuentaAtencion", align: "center" },
                // { text: "Apellido Paterno", value: "ApellidoPaterno" },
                // { text: "Apellido Materno", value: "ApellidoMaterno" },
                // { text: "Primer Nombre", value: "PrimerNombre" },
                { text: "Paciente", value: "ApeNombres" },
                { text: "N° Archivo", value: "NroArchivo", align: "center" },
                { text: "F. Financiamiento", value: "FuenteFinanciamiento", align: "center" },
                { text: "Estado Plan", value: "CuentaEstado", align: "center" },
                { text: "Consultorio Ingreso", value: "ServicioIngreso" },
                // { text: "Producto Plan", value: "TipoFinanciamiento", align: "center" },
                { text: "Fecha Ingreso", value: "FechaIngreso", align: "center" },
                { text: "Fecha Egreso", value: "FechaEgreso", align: "center" },
                { text: "Fecha Nac", value: "FechaNacimiento", align: "center" },
                { text: "Edad", value: "Edad", align: "center" },
                { text: "Acciones", value: "actions", width: 100, align: "center" },
            ],

            tipoServicio: [
            { text: "Hospitalizados", value: "H" },
            { text: "Emergencia", value: "E" },
            { text: "Consulta Externa", value: "CE" },
            /*{ text: "PreVentas Servicios", value: "PVS" },
            { text: "Exoneraciones en Farmacia", value: "EF" },
            { text: "Pacientes Externos", value: "PE" },*/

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
</style>