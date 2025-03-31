<template>
    <v-card class="elevation-0">
        <v-card-title>
                    
                    <v-icon left>{{ icon }}</v-icon>
                    <b>{{ title }}</b>
                    <v-btn v-if="$canItem('MovimientoHistoria', 'Agregar')" small icon color="primary" class="ml-1" @click="clickCrud()">
                        <v-icon >mdi-plus</v-icon>
                    </v-btn>
                    <v-spacer></v-spacer>
                    
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="6" md="3">
                    <v-text-field dense outlined clearable
                        label="N° Historia"
                        v-model="form.nroHistoria"
                        hide-details="auto"
                        class="input-prepend"
                        @keyup.enter="getData()"
                        @keypress="onlyNumber($event)"
                    >
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="6" md="3">
                    <v-text-field dense outlined clearable 
                        label="N° Archivo"
                        v-model="form.nroArchivo"
                        hide-details
                        @keyup.enter="getData()"
                        @keypress="onlyNumber($event)"
                    ></v-text-field>
                </v-col>
                <!-- <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined clearable hide-details="auto" v-model="form.desde" label="Fecha Inicio" type="date"></v-text-field>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined clearable hide-details="auto" v-model="form.hasta" label="Fecha Fin" type="date"></v-text-field>
                </v-col> -->
                
                <v-col cols="10" sm="6" md="5">
                    <CBuscadorPaciente @selected="selected" />
                </v-col>
                <v-col cols="2" md="1" sm="1" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" class="mb-2 mt-2">
                    <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                        hide-default-footer :items-per-page="itemsPerPage" density="compact" class="elevation-2 rounded">

                        <template v-slot:[`item.PacienteNombre`]="{ item }">
                            {{ item.PacienteNombre | capitalize }}
                        </template>

                        <template v-slot:[`item.FechaMovimiento`]="{ item }">
                            {{ $moment(item.FechaMovimiento).format('DD/MM/YYYY HH:mm') }}
                        </template>

                        <template v-slot:[`item.Origen.Nombre`]="{ item }">
                            {{ item.Origen.Nombre | capitalize }}
                        </template>

                        <template v-slot:[`item.Destino.Nombre`]="{ item }">
                            <td style="background-color: #dfe0e3">
                                {{ item.Destino.Nombre | capitalize }}
                            </td>
                                
                        </template>

                        <template v-slot:[`item.Atencion`]="{ item }">
                            {{ item.Atencion?.IdCuentaAtencion}}
                        </template>

                        <template v-slot:[`item.actions`]="{ item }">
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small v-bind="attrs" v-on="on">
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense>
                                    <v-list-item @click="clickCrud('show', item)">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item v-if="$canItem('MovimientoHistoria', 'Modificar')" @click="clickCrud('edit', item)">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item v-if="$canItem('MovimientoHistoria', 'Eliminar')" @click="clickCrud('delete', item)">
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
                    <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Ítems por página"
                    hide-details="auto" @change="getData()"></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="5"
                    @input="getData(false)"></v-pagination> 
                </v-col>
            </v-row>
            
        </v-card-text>
    </v-card>
</template>
<script>
export default {
    data() {
        return {
            icon: "mdi-folder-move",
            title: "MOVIMIENTO - HISTORIA CLÍNICA",
            loading: false,
            form: new Form({
                nroHistoria: null,
                nroArchivo: null,
                pacienteId: null,
                desde:  null, //Moment().format("YYYY-MM-DD"),
                hasta: null, //Moment().format("YYYY-MM-DD"),
                Descripcion: null,      
            }),
            meta: {      
            },

            headers: [
                { text: "N° Archivo", value: "Paciente.NroHistoriaClinica", align: 'center' },
                { text: "N° Historia", value: "Paciente.NroDocumento", align: 'center' },
                { text: "Paciente", value: "PacienteNombre" },
                { text: "Fecha Movimiento", value: "FechaMovimiento", align: 'center' },
                { text: "Origen", value: "Origen.Nombre" },
                { text: "Destino", value: "Destino.Nombre" },
                { text: "Motivo", value: "Motivo.Descripcion" },
                { text: "Observación", value: "Observacion" },
                { text: "Archivador", value: "EmpleadoArchivoNombres" },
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
    this.getData();
  },
    methods: {
        clickCrud(action='create', item=null,) {
                this.$emit('click:crud', {action, item})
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
                const { data } = await this.form.get("/archivoclinico/movimiento-hc", {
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

        updateItem({action, item}){
            
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdMovimiento==item.IdMovimiento)
                this.items.splice(index, 1, item)                             
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdMovimiento==item.IdMovimiento)
                this.items.splice(index, 1)
            }else{
                this.getData()
            }
        },
        onlyNumber(event) {
            const charCode = event.which ? event.which : event.keyCode;
            if (charCode < 48 || charCode > 57) {
            event.preventDefault(); // Evita la entrada si no es un número (0-9)
            }
        },
        selected(pacienteId){
            this.form.pacienteId = pacienteId
            this.getData();
        },
    },
    
}

</script>
<style scoped>
</style>