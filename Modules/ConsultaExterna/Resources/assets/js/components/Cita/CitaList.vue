<template>
    <div style="overflow-x: auto; min-width: 700px;">
        <table width="100%">
        <tr>
            <th class="border-bottom border-right text-center" style="width: 20px;">N°</th>
            <th class="border-bottom text-center" style="width: 44px;">HI</th>
            <th class="border-bottom text-center" style="width: 44px;">HF</th>
            <th class="border-bottom border-left">PACIENTE</th>
            <!--th class="border-bottom">N°ARCHIVO</th-->
            <th class="border-bottom text-center" style="width: 80px;">N° CUENTA</th>
            <th class="border-bottom text-center" style="width: 30px;">FF</th>
            <th class="border-bottom text-center">F. SOLICITUD</th>
            <th class="border-bottom text-center">USUARIO</th>
            <th class="border-bottom text-center" title="Hoja de filiación">FIL</th>
        </tr>
        <tr v-for="(cita, index) in citas" v-if="cita.IdCita" :key="cita.IdCita" :class="{'matched': cita.IdCuenta == Cuenta}">
            <td class="border-bottom border-right text-center">{{ index + 1 }}</td>
            <td class="border-bottom text-center">{{ cita.HoraInicio }}</td>
            <td class="border-bottom text-center">{{ cita.HoraFin }}</td>
            <td class="border-bottom border-left">{{ cita.ApellidosNombres }}</td>
            <!--td class="border-bottom">{{ cita.NroHistoria }}</td-->
            <td class="border-bottom text-center">{{ cita.IdCuenta }}</td>
            <td class="border-bottom text-center">{{ cita.TipoFinanciamiento }}</td>
            <td class="border-bottom text-center">
                {{ $moment(cita.FechaSolicitud).format('DD-MM-YYYY') + ' ' + cita.HoraSolicitud }}
            </td>
            <td class="border-bottom text-center">{{ cita.UsuarioCrea }}</td>
            <td class="border-bottom text-center">
                <v-btn @click="goHojaFiliacion(cita.IdPaciente)" icon small title="Hoja de filiación">
                    <v-icon color="red">mdi-file-pdf-box</v-icon>
                </v-btn>
            </td>
        </tr>
        <RecibirCita ref="RecibirCita" />
    </table>
    </div>
</template>

<script>
import RecibirCita from '../../../../../../Refcon/Resources/assets/js/components/RecibirCita/RecibirCita.vue';
export default {
    props: {
        citas: { type: Array, default: () => [] },
        Cuenta: { type: String/Number, default: null },
    },
    components:{
        RecibirCita
    },

    methods: {
        goHojaFiliacion(IdPaciente) {
            window.open(`/archivoclinico/pacientes/${IdPaciente}/hoja-filiacion`, '_blank')
        },
    },

}
</script>
<style scoped>

th {
    background-color: #f2f2f2;
    position: sticky;
    top: 0;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}

tr:hover {
    background-color: #d1d1d1;
}

tr .matched {
    background-color: #90CAF9!important;
}
tr.matched > td {
    background-color: #90CAF9!important;
}
</style>
