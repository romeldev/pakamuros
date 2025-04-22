<template>
    <v-card outlined>
        <v-simple-table dense>
            <template v-slot:default>
                <thead>
                    <tr>
                        <th class="text-center" colspan="2">
                            {{ title }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th>Diagnósticos</th>
                        <td>
                            <ul class="custom-li">
                                <li v-for="(diagnostico, key) in programacionCE.Diagnosticos" :key="key">
                                    <b>{{ diagnostico.Codigo }}:</b> {{ diagnostico.Descripcion }}
                                </li>
                            </ul>
                            <p v-if="programacionCE.Diagnosticos && programacionCE.Diagnosticos.length === 0">
                                No hay diagnósticos disponibles.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th>Procedimientos</th>
                        <td>
                            <ul class="custom-li">
                                <li v-for="(procedimiento, key) in programacionCE.Procedimientos" :key="key">
                                    <b>{{ procedimiento.Codigo }}:</b> {{ procedimiento.Nombre }}
                                </li>
                            </ul>
                        </td>
                    </tr>
                    <tr>
                        <th>Cirujano</th>
                        <td>
                            <ul class="custom-li">
                                <li v-for="(cirujano, key) in programacionCE.Cirujanos" :key="key">
                                    {{ cirujano.ApellidosNombres }}
                                </li>
                            </ul>
                        </td>
                    </tr>
                    <tr>
                        <th>Anestesiologo</th>
                        <td>
                            <ul class="custom-li">
                                <li v-for="(anestesiologo, key) in programacionCE.Anestesiologos" :key="key">
                                    {{ anestesiologo.ApellidosNombres }}
                                </li>
                            </ul>
                        </td>
                    </tr>
                    <tr>
                        <th>Especialidad</th>
                        <td>{{ programacionCE.Especialidad }}</td>
                    </tr>
                    <tr>
                        <th>Tipo Anestesia</th>
                        <td>{{ programacionCE.TipoAnestesia }}</td>
                    </tr>
                    <tr>
                        <th>Sala</th>
                        <td>{{ programacionCE.Sala }}</td>
                    </tr>
                    <tr>
                        <th>Tiempo</th>
                        <td>{{ programacionCE.Tiempo }}</td>
                    </tr>
                    <tr>
                        <th>Observaciones</th>
                        <td>{{ programacionCE.Observaciones }}</td>
                    </tr>

                </tbody>
            </template>
        </v-simple-table>
    </v-card>
</template>

<script>
import { mapState } from 'vuex';

export default {
    props: {
        programacion: {
            type: Object,
            required: true,
        },
        atencion: {
            type: Object,
            required: true,
        },
    },

    data() {
        return {
            title: 'III.- PROGRAMACIÓN',
            programacionCE: {}

        }
    },
    mounted() {
        // this.obtenercuentaexterna()
 
    },

    computed: {

        ...mapState({
            atencion: state => state.cqx.atencion.data,
            programacion: state => state.cqx.atencion.programacion,
        }),

        programacionCqx() {

            // console.log('atencion',this.atencion.IdAtencion);
            // console.log('atencion',this.atencion);
            return this.atencion.ProgramacionCqx || {}
        }

    },
    methods: {
        async obtenercuentaexterna() {
            const id = this.$route.params.id;

            console.log('prueba', id)

            try {

                const { data } = await axios.get(`/cqx/programaciones/buscar/cuentasCE/${id}`);
                // const idAtencionFinal = data.IdAtencionFinal;
                // this.$router.push({ name: 'cqx.atencion.index', params: { id: idAtencionFinal } });
                console.log('data', data);
                this.programacionCE = data.data.ProgramacionCqx


                console.log('programacionCE', this.programacionCE)


            } catch (error) {
                console.error('Error al buscar cuenta externa', error);
            }
        }
    },




}
</script>

<style scoped>
.custom-li {
    padding-left: 0px;
    margin-bottom: 0;
    list-style-type: none;
}
</style>
