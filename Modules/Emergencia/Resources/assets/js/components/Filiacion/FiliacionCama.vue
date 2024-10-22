<template>
    <v-card outlined>
        <v-simple-table dense class="theme--light.v-data-table ">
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
                        <th width="100">Servicio<!--Especialidad--></th>
                        <td>{{ cama.EspecialidadActual }}</td>
                    </tr>
                    <tr>
                        <th width="100">Consultorio / Ambiente</th>
                        <td>{{ cama.ServicioActual }}</td>
                    </tr>
                    <tr>
                        <th>Estancia Hospitalaria</th>
                        <td>{{ tiempoEstancia }}</td>
                    </tr>
                    <tr>
                        <th>Estancia en Consultorio</th>
                        <td>{{ tiempoEnConsultorio }}</td>
                    </tr>
                    <tr>
                        <th>Cama</th>
                        <td>{{ cama.Codigo }}</td>
                    </tr>
                    <tr>
                        <th>Tipo</th>
                        <td>{{ cama.Tipo?.Descripcion }}</td>
                    </tr>
                    <tr>
                        <th>Estado</th>
                        <td>
                            <v-chip x-small dark
                                v-if="cama.Estado?.IdEstadoCama"
                                :color="cama.Estado?.Color"
                            >{{ cama.Estado?.Descripcion }}</v-chip>
                        </td>
                    </tr>
                </tbody>
            </template>
        </v-simple-table>
    </v-card>
</template>

<script>
export default {
    props: {
        //cama: { type: Object},
        atencion: { type: Object },
        estanciaActual: { type: Object},
    },

    data() {
        return {
            title: 'III.- INFORMACIÓN - ACTUAL', //CAMA
            //countdown: '',
        }
    },

    computed:{

        tiempoEstancia(){
            return this.updateCountdown(this.atencion.FechaHoraIngreso)
        },

        tiempoEnConsultorio(){
            return this.updateCountdown(this.estanciaActual.FechaHoraOcupacion)
        },
        
        cama(){
            return this.estanciaActual.Cama
        }
    },

    methods: {
        updateCountdown(fecha) {
            //let fecha = this.atencion.FechaHoraIngreso
            // fecha = '2023-02-06 15:09:00'
            let countdown = ''
            let diff = this.$moment().diff(this.$moment(fecha));
            let days = Math.floor(diff / (1000 * 60 * 60 * 24));
            let hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            let minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            let seconds = Math.floor((diff % (1000 * 60)) / 1000);

            if(days == 0){
                if(hours == 0){
                    if(minutes == 0){
                        countdown = `${seconds} segundos`;
                    }else {
                        countdown = `${minutes} minutos`;
                    }
                }else {
                    countdown = `${hours} horas`;
                }
            }else {
                countdown = `${days} dias`;
            }

            return countdown
            // this.countdown = `${days}d ${hours}h ${minutes}m ${seconds}s`
        }
    }
}
</script>

<style scoped>
.theme--light.v-data-table .v-data-table__wrapper th {
    background: #fff; /* Color de  124A71 fondo oscuro */
    color: rgb(15, 14, 14) !important;
}

/* Estilo para el cuerpo de la tabla (por defecto) */
.custom-table tbody td {
    background: #ffffff; /* Fondo de las celdas del cuerpo */
    color: #333333; /* Color del texto de las celdas */
}

/* Opcional: fondo alternativo para filas pares e impares */
.custom-table tbody tr:nth-child(even) {
    background: #f9f9f9; /* Fondo alternativo para las filas pares */
}

.custom-table tbody tr:nth-child(odd) {
    background: #ffffff; /* Fondo alternativo para las filas impares */
}
</style>
