<template>
    <v-container fluid>
        <v-row>
            <v-col cols="12">
                <h4>
                    <span>Administración de camas</span>
                    <v-btn
                        depressed
                        color="primary"
                        :loading="cargando"
                        v-if="can('CamasHospitalizacion', 'Agregar')"
                        class="float-right text-xs mr-2"
                        @click="registrar()"
                    >
                        <i class="fa fa-plus"></i> &nbsp; REGISTRAR
                    </v-btn>
                </h4>
                <hr>
            </v-col>
        </v-row>

        <listado-camas-component
            :IdTipoServicio                     = IdTipoServicio
            :IdServicioPropietario.sync         = IdServicioPropietario
            :cama.sync                          = cama
            :TipoComportamiento                 = tipoComportamiento
            :accion.sync                        = accion
            :modalShow.sync                     = modalShow
        ></listado-camas-component>

        <cama-modal-component
            :IdTipoServicio                     = IdTipoServicio
            :IdServicioPropietario              = IdServicioPropietario
            :cama.sync                          = cama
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
        cama: {},
        accion: ''
    }),

    methods: {
        registrar() {
            if(!this.IdServicioPropietario) { return alert('Debe seleccionar un servicio para proceder con la acción') }
            this.accion = 'registrar';
            this.modalShow = true;
        }
    }

}
</script>
