<template>
    <v-card elevation="0">
        <v-card-text>
            <table width="100%" border="1" v-if="cabId">
                <thead>
                    <tr>
                        <th colspan="16">
                            <div class="d-flex">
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
                <tbody>
                    <tr v-for="(item, index) in records" :key="index">
                        <td>{{ item.sala }}</td>
                        <td>{{ item.orden }}</td>
                        <td>{{ item.paciente_text }}</td>
                        <td>{{ item.hc }}</td>
                        <td>{{ item.dni }}</td>
                        <td>{{ item.edad_text }}</td>
                        <td>{{ item.diagnostico }}</td>
                        <td>{{ item.procedimiento }}</td>
                        <td>{{ item.cormobilidad }}</td>
                        <td>{{ item.especialidad }}</td>
                        <td>{{ item.t_anestesia }}</td>
                        <td>{{ item.cirujano }}</td>
                        <td>{{ item.anestesiologo }}</td>
                        <td>{{ item.observacion }}</td>
                        <td>{{ item.turno_text }}</td>
                        <td>{{ item.tiempo }}</td>
                    </tr>
                </tbody>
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
    data: () => ({
        apiUrl: "/cqx/sop/programacion",
        records: [],
        meta: [],
        form: new Form({}),
    }),
    computed: {
        ...mapGetters({
            fechaFmt: "cqx/sopp/GET_FECHA_FMT",
        }),
    },
    mounted() {
        this.getRecords();
    },
    methods: {
        async getRecords() {
            let cabId = this.$route.params.id;
            if (!cabId) return;
            try {
                const { data } = await axios.get(this.apiUrl + `?cab_id=${cabId}`);
                this.records = data;
            } catch (error) {
                this.$toast('error', error)
            }
        }
    },
};
</script>
