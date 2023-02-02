<template>
    <v-card outlined>
        <v-card-subtitle>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
        </v-card-subtitle>
        <v-card-text>
            <v-row no-gutters>
                <v-col cols="6">Cuenta: {{ atencion.IdCuenta }}</v-col>
                <v-col cols="6">Atencion: {{ atencion.IdCuenta }}</v-col>
                <v-col cols="12">Origen: {{ atencion.Origen }}</v-col>
                <v-col cols="12">Servicio: {{ atencion.ServicioIngreso }} </v-col>
                <v-col cols="12">Medico: {{ atencion.MedicoIngreso }}</v-col>
                <v-col cols="12">Fecha: {{ atencion.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm') }}</v-col>
                <v-col cols="12">Gravedad: {{ atencion.Gravedad }}</v-col>
                <v-col cols="12">Causa Externa de Morvilidad: {{ atencion.CausaExternaMorbilidad }}</v-col>
                <v-col cols="12">Financiamiento: {{ atencion.FuentaFinanciamiento }}/{{ atencion.TipoFinanciamiento }}</v-col>
                <v-col cols="12">Edad: {{ atencion.EdadText }}</v-col>
                <v-col cols="12">Acompañante: {{ atencion.NombreAcompaniante }}</v-col>

                
                <v-col cols="6" v-if="atencion.IdOrigenAtencion==21">Tipo.Ref: {{ atencion.TipoReferenciaOrigen }}</v-col>
                <v-col cols="6" v-if="atencion.IdOrigenAtencion==21">N°.Ref: {{ atencion.NroReferenciaOrigen }}</v-col>
                <v-col cols="12" v-if="atencion.IdOrigenAtencion==21">Estab.Ref: {{ atencion.EstablecimientoOrigen }}</v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        atencion: { type: Object, default: () => {} }
    },

    data() {
        return {
            icon: 'mdi-file',
            title: 'ADMISION',
        }
    }
}
</script>

<style>

</style>
