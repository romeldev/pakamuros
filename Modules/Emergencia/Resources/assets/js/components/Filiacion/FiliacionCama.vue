<template>
    <v-card outlined>
        <v-simple-table dense class="theme--light.v-data-table ">
            <template v-slot:default>
                <thead>
                    <tr>
                        <th class="text-center" style="background-color: #115884; color: white !important;" colspan="2">
                            {{ title }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th width="100">Servicio<!--Especialidad--></th>
                        <td>{{ estanciaActual.Especialidad }}</td>
                    </tr>
                    <tr>
                        <th width="100">Consultorio / Ambiente</th>
                        <td>{{ estanciaActual.Servicio }}</td>
                    </tr>
                    <tr>
                        <th>Estancia Hospitalaria</th>
                        <td>{{ timeEstancia }}</td>
                    </tr>
                    <tr>
                        <th>Estancia en Consultorio</th>
                        <td>{{ timeServicio }}</td>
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
            timeEstancia: '',
            timeServicio: '',
            intervalId: null,
        }
    },

    mounted(){        
        this.actualizarTiempos()
        this.intervalId = setInterval(this.actualizarTiempos, 1000)
    },

    beforeDestroy() {
        clearInterval(this.intervalId);
    },

    computed:{

        cama(){
            return this.estanciaActual.Cama
        },

        emerHosp(){
            return this.atencion.EmerHosp
        },

        exisEmerHosp(){
            return this.atencion.EmerHosp != null
        }

    },

    methods: {
        updateCountdown(fecha, hosp=false) {

            let fechaHoraEgreso = this.atencion?.FechaHoraEgreso;
            let fechaEgreso = fechaHoraEgreso ? this.$moment(fechaHoraEgreso) :  this.$moment()
            
            let diff = fechaEgreso.diff(this.$moment(fecha))
            let diff2 = 0

            if(hosp){              
                fechaHoraEgreso = this.emerHosp.Atencion?.FechaHoraEgreso;
                fechaEgreso = fechaHoraEgreso ? this.$moment(fechaHoraEgreso) :  this.$moment()
                diff2 = fechaEgreso.diff(this.$moment(this.emerHosp.Atencion.FechaHoraIngreso));
            }

            diff = diff + diff2

            let countdown = ''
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
        },

        /*getTime(fecha2){
            let fecha = this.$moment(fecha2);
            //let ahora = this.$moment();
            let fechaEgreso = this.atencion.FechaHoraEgreso ? this.$moment(this.atencion.FechaHoraEgreso) :  this.$moment()

            let diferencia = this.$moment.duration(fechaEgreso.diff(fecha));

            let dias = Math.floor(diferencia.asDays());
            let horas = diferencia.hours();
            let minutos = diferencia.minutes();

            return  `${dias} días, ${horas} horas, ${minutos} minutos`;
        },*/

        actualizarTiempos() {
            this.timeEstancia = this.updateCountdown(this.atencion.FechaHoraIngreso, this.exisEmerHosp)
            this.timeServicio = this.updateCountdown(this.estanciaActual.FechaHoraOcupacion)
        },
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
