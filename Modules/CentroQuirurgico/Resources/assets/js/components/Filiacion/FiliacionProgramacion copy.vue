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
                                <li v-for="(diagnostico, key) in programacion.Diagnosticos" :key="key">
                                    <b>{{diagnostico.Codigo}}:</b> {{diagnostico.Descripcion}}
                                </li>
                            </ul>
                        </td>
                    </tr>
                    <tr>
                        <th>Procedimientos</th>
                        <td>
                            <ul class="custom-li">
                                <li v-for="(procedimiento, key) in programacion.Procedimientos" :key="key">
                                    <b>{{procedimiento.Codigo}}:</b> {{procedimiento.Nombre}}
                                </li>
                            </ul>
                        </td>
                    </tr>
                    <tr>
                        <th>Cirujano</th>
                        <td>
                            <ul class="custom-li">
                                <li v-for="(cirujano, key) in programacion.Cirujanos" :key="key">
                                    {{cirujano.ApellidosNombres}}
                                </li>
                            </ul>
                        </td>
                    </tr>
                    <tr>
                        <th>Anestesiologo</th>
                        <td>
                            <ul class="custom-li">
                                <li v-for="(anestesiologo, key) in programacion.Anestesiologos" :key="key">
                                    {{anestesiologo.ApellidosNombres}}
                                </li>
                            </ul>
                        </td>
                    </tr>
                    <tr>
                        <th>Especialidad</th>
                        <td>{{ programacion.Especialidad }}</td>
                    </tr>
                    <tr>
                        <th>Tipo Anestesia</th>
                        <td>{{ programacion.TipoAnestesia }}</td>
                    </tr>
                    <tr>
                        <th>Sala</th>
                        <td>{{ programacion.Sala }}</td>
                    </tr>
                    <tr>
                        <th>Tiempo</th>
                        <td>{{ programacion.Tiempo }}</td>
                    </tr>
                    <tr>
                        <th>Observaciones</th>
                        <td>{{ programacion.Observaciones }}</td>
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
        }
    },
    // computed: {
    //     programacion() {
    //         return this.atencion.programacion || {}
    //     }
    // },
    computed: {
        ...mapState({
            atencion: state => state.cqx.atencion.data, // Este ya es accedido desde el Vuex
        }),
        
   
    
    

    }

    

}
</script>

<style scoped>
    .custom-li {
        padding-left: 0px;
        margin-bottom: 0;
        list-style-type: none;
    }
</style>
