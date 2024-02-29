<template>
    <table width="100%">
        <tr>
            <th class="border-bottom">HI</th>
            <th class="border-bottom">HF</th>
            <th class="border-bottom">PACIENTE</th>
            <th class="border-bottom">N°ARCHIVO</th>
            <th class="border-bottom">N°CUENTA</th>
            <th class="border-bottom">FF</th>
            <th class="border-bottom">F.SOLICITUD</th>
            <th class="border-bottom">USUARIO</th>
        </tr>
        <tr v-for="cita in citas" v-if="cita.IdCita" :key="cita.IdCita" :class="{'matched': cita.IdCuenta == Cuenta}">
            <td class="border-bottom">{{ cita.HoraInicio }}</td>
            <td class="border-bottom">{{ cita.HoraFin }}</td>
            <td class="border-bottom">{{ cita.ApellidosNombres }}</td>
            <td class="border-bottom">{{ cita.NroHistoria }}</td>
            <td class="border-bottom">{{ cita.IdCuenta }}</td>
            <td class="border-bottom">{{ cita.TipoFinanciamiento }}</td>
            <td class="border-bottom">
                {{ $moment(cita.FechaSolicitud).format('YYYY-MM-DD') + ' ' + cita.HoraSolicitud }}
            </td>
            <td class="border-bottom">{{ cita.UsuarioCrea }}</td>
        </tr>
    </table>
</template>

<script>
export default {
    props: {
        citas: { type: Array, default: () => [] },
        Cuenta: { type: String/Number, default: null },
    },

}
</script>
<style>

tr .matched {
    background-color: #90CAF9!important;
}
tr.matched > td {
    background-color: #90CAF9!important;
}
</style>
