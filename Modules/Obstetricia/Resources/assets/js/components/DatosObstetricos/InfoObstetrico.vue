<template>
    <v-card outlined :loading="loading">
        <v-card-subtitle class="py-2">
            <v-icon size="20">{{ icon }}</v-icon>&nbsp;{{ title }}
        </v-card-subtitle>
        <v-card-text>
            Nombres Completos:  <strong>{{ obstetricos.paciente?.ApellidoPaterno }} {{ obstetricos.paciente?.ApellidoMaterno  }} {{ obstetricos.paciente?.PrimerNombre || '-' }}</strong> <br>
            Fecha Nac. : <strong>{{ obstetricos.paciente?.FechaNacimiento | moment('DD/MM/YYYY') || '-' }}</strong> <br>
            Condición Materna: <strong>{{ obstetricos.condicion_materna?.Descripcion || '-' }}</strong> <br>
            Fecha Última Menstruación: <strong>{{ obstetricos.FechaUltimaMenstruacion | moment('DD/MM/YYYY') || '-' }}</strong> <br>
            Fecha Probable Parto: <strong>{{ obstetricos.FechaProbableParto | moment('DD/MM/YYYY') || '-' }}</strong> <br>
            Edad Gest. Seman. : <strong>{{ obstetricos.EdadGestacionalSemanas  || '-' }}</strong> <br>
            Edad Gest. Días. : <strong>{{ obstetricos.EdadGestacionalDias  || '-' }}</strong><br>
            Gesta: <strong>{{ obstetricos.Gesta  || '-' }}</strong> <br>
            Paridad: <strong>{{ obstetricos.Paridad  || '-' }}</strong>  <br>
            Partos: <strong>{{ obstetricos.NroPartos  || '-' }}</strong>  <br>
            Cesáreas: <strong>{{ obstetricos.NroCesareas  || '-' }}</strong> <br>
            Fecha Última Parto: <strong>{{ obstetricos.FechaUltimaParto | moment('DD/MM/YYYY') || '-' }}</strong> <br>
            
        </v-card-text>
    </v-card>
</template>
<script>
export default {
    props: {
        idAtencion: { type: Number, required: true }
    },


    data() {
        return {
            icon: 'mdi-human-male',
            title: 'DATOS OBSTETRICOS',
            obstetricos: {}, 
            loading: false,
        }
    },
    mounted() {
       // console.log('🧪 idAtencion recibido:', this.idAtencion);
        if (this.idAtencion) {
            this.obtenerDatosObstetricos(this.idAtencion);
        }
    },

    methods: {
        async obtenerDatosObstetricos(idAtencion) {
            try {
                const { data } = await axios.get(`/obstetricia/obtener-datosObstetricos/${idAtencion}`);
              //  console.log('🧪 Datos obstétricos recibidos:', data);  // <--- aquí
                this.obstetricos = data || {};
            } catch (e) {
                console.error('❌ Error al obtener datos obstétricos:', e);
            }
        }
    }
}
</script>

<style></style>
