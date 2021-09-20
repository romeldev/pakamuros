<template>
    <v-container fluid>
        <v-row>
            <v-col cols="12">
                <h4>
                    <span>Administración de camas</span>
                    <v-btn
                        depressed
                        color="success"
                        :loading="cargando"
                        v-if="can('CamasHospitalizacion', 'Agregar')"
                        class="float-right text-xs mr-2"
                    >
                        <i class="fa fa-plus"></i> &nbsp; REGISTRAR
                    </v-btn>
                </h4>
                <hr>
            </v-col>
        </v-row>

        <listado-camas-component
            :id-tipo-servicio                   = IdTipoServicio
            :IdServicioPropietario.sync         = IdServicioPropietario
            :cama                               = cama
            :tipo-comportamento                 = tipoComportamiento
            :accion                             = accion
            :modal-show                         = modalShow
        ></listado-camas-component>

    </v-container>
</template>

<script>
import ListadoCamasComponent from '../components/ListadoCamasComponent';

export default {
    components: {
        ListadoCamasComponent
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
        accion: null
    }),

    methods: {

    }

}
</script>
