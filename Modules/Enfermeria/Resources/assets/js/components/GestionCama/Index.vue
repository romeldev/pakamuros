<template>
    <v-container fluid>
        <v-row>
            <v-col cols="12">
                <h4>
                    <v-chip color="grey lighten-2" label><span class="text-h5">EMERGENCIA</span></v-chip>
                    <v-chip color="blue blue-lighten-5" label><span class="text-white"><v-icon>mdi-bed</v-icon> Administración de camas</span></v-chip>
                    <v-btn
                        depressed
                        color="primary"
                        :loading="cargando"
                        v-if="can('CamasHospitalizacion', 'Agregar')"
                        class="float-right text-xs mr-2"
                        @click="registrar()"
                    >
                        <i class="fa fa-plus"></i> &nbsp; NUEVO INGRESO
                    </v-btn>
                </h4>
                <hr>
            </v-col>
        </v-row>

        <resource-list
            :IdTipoServicio                     = IdTipoServicio
            :IdServicioPropietario.sync         = IdServicioPropietario
            :IdCama.sync                        = IdCama
            :TipoComportamiento                 = tipoComportamiento
            :accion.sync                        = accion
            :modalShow.sync                     = modalShow
        ></resource-list>

        <resource-form 
            :IdServicioPropietario              = IdServicioPropietario
            :IdCama.sync                        = IdCama
            :accion.sync                        = accion
            :modalShow.sync                     = modalShow
        ></resource-form>

    </v-container>
</template>

<script>
import ResourceForm from './GestionCamaForm.vue'
import ResourceList from './GestionCamaList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },
    data: () => ({
        // Interfaz
        cargando: false,

        // Propiedades compartidas
        tipoComportamiento: 'static',
        IdTipoServicio: 2,
        IdServicioPropietario: null,
        modalShow: false,
        IdCama: null,
        accion: ''
    }),

    methods: {
        registrar() {
            // if(!this.IdServicioPropietario) { return alert('Debe seleccionar un servicio para proceder con la acción') }
            this.accion = 'registrar';
            this.modalShow = true;
        }
    }

}
</script>
