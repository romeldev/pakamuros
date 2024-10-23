<template>
    <v-card >
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
                    <b class="mt-1">{{ title }}</b>
                    <v-btn small icon color="primary" class="ml-3"
                        @click="registrar()"
                        v-if="can('CamasHospitalizacion', 'Agregar')"
                    >
                        <v-icon>mdi-plus</v-icon>
                    </v-btn>
        </v-card-title>


        <v-card-text class="pa-0" >
            <v-row class="pa-0">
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
            </v-row>
        </v-card-text>

    </v-card>
</template>

<script>
import ListadoCamasComponent from '../components/ListadoCamasComponent.vue';
import CamaModalComponent from "../components/CamaModalComponent.vue";

export default {
    components: {
        ListadoCamasComponent,
        CamaModalComponent
    },
    data: () => ({
        // Interfaz
        cargando: false,
        title: 'Administración de CAMAS',
        icon: 'mdi-bed',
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
