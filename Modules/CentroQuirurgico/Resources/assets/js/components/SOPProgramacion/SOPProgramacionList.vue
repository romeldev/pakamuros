<template>
    <v-card elevation="0">
        <v-card-text>
            <table width="100%" border="1">
                <thead>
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
import { mapActions, mapState } from "vuex";
export default {
    props: {
        permissions: {
            type: String,
        },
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
