<template>
    <v-container fluid>
        <v-row>
            <v-col cols="12">
                <h4>
                    <v-chip color="grey lighten-2" label><span class="text-h5">HOSPITALIZACIÓN</span></v-chip>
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

        <listado-camas-component
            :IdTipoServicio                     = IdTipoServicio
            :IdServicioPropietario.sync         = IdServicioPropietario
            :IdCama.sync                        = IdCama
            :TipoComportamiento                 = tipoComportamiento
            :accion.sync                        = accion
            :modalShow.sync                     = modalShow
        ></listado-camas-component>

        <cama-modal-component
            :IdServicioPropietario              = IdServicioPropietario
            :IdCama.sync                        = IdCama
            :accion.sync                        = accion
            :modalShow.sync                     = modalShow
        ></cama-modal-component>

    </v-container>
</template>

<script>
import ListadoCamasComponent from '../components/ListadoCamasComponent';
import CamaModalComponent from "../components/CamaModalComponent";

export default {
    components: {
        ListadoCamasComponent,
        CamaModalComponent
    },
    data: () => ({
        // Interfaz
        cargando: false,

        // Propiedades compartidas
        tipoComportamiento: 'static',
        IdTipoServicio: 3,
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
