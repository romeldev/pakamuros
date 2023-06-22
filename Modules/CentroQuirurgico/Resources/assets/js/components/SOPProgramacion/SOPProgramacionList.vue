<template>
    <v-card elevation="0">
        <v-card-text>
            <table width="100%" border="1" v-if="cabId">
                <thead>
                    <tr>
                        <th colspan="16">
                            <div class="d-flex">
                                <h4>CENTRO QUIRURGICO - PROGRAMACIÓN DE SALAS <strong>{{ fechaFmt }}</strong></h4>
                                <v-spacer></v-spacer>
                                <v-btn small color="primary" @click="$emit('click:crud')">+NUEVO</v-btn>
                            </div>
                        </th>
                    </tr>
                    <tr>
                        <th>SALA</th>
                        <th>N°</th>
                        <th>APELLIDOS Y NOMBRES</th>
                        <th>HC</th>
                        <th>DNI</th>
                        <th>EDAD</th>
                        <th>DIAGNÓSTICO</th>
                        <th>PROCEDIMIENTO</th>
                        <th>CORMOBILIDAD</th>
                        <th>ESPECIALIDAD</th>
                        <th>T.ANEST.</th>
                        <th>CIRUJANO</th>
                        <th>ANESTESIÓLOGO</th>
                        <th>OBS.</th>
                        <th>TURNOS</th>
                        <th>TIEMPO</th>
                    </tr>
                </thead>
            </table>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapGetters } from "vuex";
export default {
    props: {
        permissions: {
            type: String,
        },
        cabId: {
            default: null,
        },
    },
    computed: {
        ...mapGetters({
            fechaFmt: "cqx/sopp/GET_FECHA_FMT",
        }),
    },
    data: () => ({
        meta: [],
        apiUrl: "/cqx/sop/programacion",
        form: new Form({}),
    }),
    methods: {
    },
};
</script>
