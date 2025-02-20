<template>
    <v-card outlined>
        <v-card-text style="overflow-x: auto;">
            <table width="100%" border="1" style="min-width: 400px;">
                <thead>
                    <tr class="text-center">
                        <th width="14.2%">Lunes</th>
                        <th width="14.2%">Martes</th>
                        <th width="14.2%">Miércoles</th>
                        <th width="14.2%">Jueves</th>
                        <th width="14.2%">Viernes</th>
                        <th width="14.2%">Sábado</th>
                        <th width="14.2%">Domingo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="semana in calendar" :key="semana.numero">
                        <td v-for="dia in semana.dias" :key="`${semana.numero}-${dia.numero}`" height="48"
                            class="text-center" :set="nroCupos = cuposFree(dia)">

                            <v-card tile v-if="dia.fecha != null" height="100%" @click="onClick(dia)"
                                :color="CardColor(dia)">
                                <strong>{{ dia.fecha.split('-')[2] }}</strong>
                                <br>
                                <v-icon :color="IconColor(nroCupos)" v-if="dia.programacion">
                                    mdi-clock-time-four-outline
                                </v-icon>
                                <strong v-if="showNroCupos(dia)" :class="nroCupos == 0 ? 'text-danger' : 'text-primary'">
                                    {{ nroCupos }}
                                </strong>
                                <!-- <strong v-if="programacion?.Fecha == dia.fecha">{{ programacion.CuposFreeCount }}</strong> -->
                            </v-card>
                            <v-card tile v-else height="100%" color="grey lighten-2">
                                <!-- X -->
                            </v-card>
                        </td>
                    </tr>
                </tbody>
            </table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        periodo: { type: String, required: true },
        fechasProgramadas: { type: Array, default: () => [] },
        value: { type: undefined },
        programaciones: { type: Array, default: () => [] },
        programacion: { type: Object, default: () => null },
    },

    data() {
        return {
            selected: null,
            calendar: []
        }
    },

    computed: {
        currentDay() {
            return this.$moment()
        }
    },
    watch: {
        periodo: {
            handler: function (value) {
                this.buildStruct()
                this.setDates()
            },
            immediate: true
        },

        fechasProgramadas: {
            handler: function (value) {
                this.calendar.forEach(semana => {
                    semana.dias.forEach(dia => {
                        dia.programacion = value.includes(dia.fecha)
                    })
                })
            },
            immediate: true
        },
    },

    methods: {

        calendarItem(semana, dia) {
            return this.calendar.find(x => x.dia == dia && x.semana == semana)
        },
        CardColor(dia) {
            if (this.value == dia.fecha) return 'primary lighten-3'
            let tempDia = this.$moment(dia.fecha, 'YYYY-MM-DD')
            if (tempDia.isBefore(this.currentDay)) return 'grey lighten-2'
            return null
        },
        IconColor(nroCupos) {
            return nroCupos > 0 ? 'primary' : 'error'
        },
        showNroCupos(dia) {
            if (this.programaciones.length === 0) return false;
            return this.programaciones.some(x => x.Fecha == dia.fecha)
        },
        cuposFree(dia) {
            if (this.programacion && this.programacion.Fecha == dia.fecha) return this.programacion.CuposFreeCount;
            if (this.programaciones.length === 0) return 0;
            let filters = this.programaciones.filter(x => x.Fecha == dia.fecha)
            if (filters.length === 0) return 0;
            return filters.reduce((acc, x) => acc + x.CuposFreeCount, 0)
        },

        onClick(data) {
            if (data.fecha === this.value) {
                this.$emit('input', null)
            } else if (data.programacion) {
                this.$emit('input', data.fecha)
            } else {
                return;
            }
            this.$emit('change', data)
        },

        getNumeroDia(value) {
            // 0: Domingo
            // 1: Lunes
            // 2: Martes
            // 3: Miercoles
            // 4: Jueves
            // 5: Viernes
            // 6: Sabado
            if (value == 0) return 7
            return value
        },

        buildStruct() {
            this.calendar = []
            for (let semana = 1; semana <= 6; semana++) {
                let dias = []
                for (let dia = 1; dia <= 7; dia++) {
                    dias.push({
                        semana: semana,
                        numero: dia,
                        fecha: null,
                        programacion: false,
                    })
                }
                this.calendar.push({
                    numero: semana,
                    dias: dias,
                })
            }
        },

        setDates() {
            const momentPeriodo = this.$moment(this.periodo, 'YYYY-MM');
            const diaInicial = this.getNumeroDia(momentPeriodo.startOf('month').day())
            let dayCounter = 1

            this.calendar.forEach(semana => {
                semana.dias.forEach(dia => {
                    if (semana.numero == 1 && dia.numero < diaInicial) {
                        dia.fecha = null
                        dia.eventos = []
                        return
                    } else {
                        if (dayCounter > momentPeriodo.daysInMonth()) {
                            dia.fecha = null
                            dia.eventos = []
                            return
                        } else {
                            dia.fecha = this.$moment(`${this.periodo}-${dayCounter}`, 'YYYY-MM-DD').format('YYYY-MM-DD')
                            dayCounter++
                        }
                    }
                })
            })
        }
    }


}
</script>

<style></style>
