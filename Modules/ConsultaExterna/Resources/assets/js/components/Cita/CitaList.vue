<template>
    <table width="100%">
        <tr>
            <!-- <th class="border-bottom border-right">N°</th> -->
            <th class="border-bottom text-center">HI</th>
            <th class="border-bottom text-center">HF</th>
            <th class="border-bottom">Paciente</th>
            <!--th class="border-bottom">N°ARCHIVO</th-->
            <th class="border-bottom text-center">N° Cuenta</th>
            <th class="border-bottom text-center">FF</th>
            <th class="border-bottom text-center">F. Solicitud</th>
            <th class="border-bottom text-center">Usuario</th>
            <th class="border-bottom text-center" title="Hoja de filiación">Filiación</th>
        </tr>
        <tr v-for="(cita, index) in citas" v-if="cita.IdCita" :key="cita.IdCita" :class="{'matched': cita.IdCuenta == Cuenta}">
            <!-- <td class="border-bottom border-right">{{ index + 1 }}</td> -->
            <td class="border-bottom text-center">{{ cita.HoraInicio }}</td>
            <td class="border-bottom text-center">{{ cita.HoraFin }}</td>
            <td class="border-bottom">{{ cita.ApellidosNombres }}</td>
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
    </table>
</template>

<script>
export default {
    props: {
        citas: { type: Array, default: () => [] },
        Cuenta: { type: String/Number, default: null },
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
