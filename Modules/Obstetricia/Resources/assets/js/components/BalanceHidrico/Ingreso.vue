<template>
    <div>
        <table width="100%" border="1">
            <thead>
                <tr class="text-center bg-grey">
                    <th colspan="7">INGRESOS</th>
                </tr>
                <tr class="text-center bg-grey">
                    <th style="width: 55%;" colspan="3"></th>
                    <th v-for="(item, index) in turno" :key="index" class="form-celda">{{ item }}</th>
                    <th class="form-celda">TOTAL</th>
                </tr>
            </thead>
            <tbody>

                <tr class="text-center">
                    <td class="vertical-text bg-grey" rowspan="3"> Vía Oral / <br> Enteral</td>
                    <td colspan="2">DIETA</td>
                    <td v-for="(item, index) in turno" :key="index" :style="{ color: colorTurno(item) }">
                        <div :class="form.DIET[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.DIET[index]"
                                @save="saveValor(form.DIET[index], item, 1)"
                            >
                                <span class="fixed-width-span">{{ form.DIET[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.DIET[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.DIET[index]" icon small @click="getHistorial(1,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td>{{ totalParametro(form.DIET) }}</td>
                </tr>

                <tr class="text-center">
                    <td colspan="2">HIDRATACIÓN</td>
                    <td v-for="(item, index) in turno" :key="index" :style="{ color: colorTurno(item) }">
                        <div :class="form.HIDR[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.HIDR[index]"
                                @save="saveValor(form.HIDR[index], item, 2)"
                            >
                                <span class="fixed-width-span">{{ form.HIDR[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.HIDR[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.HIDR[index]" icon small @click="getHistorial(2,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td>{{ totalParametro(form.HIDR) }}</td>
                </tr>

                <tr class="text-center">
                    <td colspan="2">TRATAMIENTO</td>
                    <td v-for="(item, index) in turno" :key="index" :style="{ color: colorTurno(item) }">
                        <div :class="form.TRATVOE[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.TRATVOE[index]"
                                @save="saveValor(form.TRATVOE[index], item, 3)"
                            >
                                <span class="fixed-width-span">{{ form.TRATVOE[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.TRATVOE[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.TRATVOE[index]" icon small @click="getHistorial(3,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td>{{ totalParametro(form.TRATVOE) }}</td>
                </tr>

                <tr>
                    <td rowspan="12" class="vertical-text text-center bg-grey">Vía Parenteral</td>
                    <td rowspan="5" class="vertical-text text-center bg-grey">Soluciones</td>
                    <td>Cloruro de Sodio al 0.9%</td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.NACL[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.NACL[index]"
                                @save="saveValor(form.NACL[index], item, 4)"
                            >
                                <span class="fixed-width-span">{{ form.NACL[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.NACL[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.NACL[index]" icon small @click="getHistorial(4,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.NACL) }}</td>
                </tr>

                <tr>
                    <td>Dextrosa</td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.DEXT[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.DEXT[index]"
                                @save="saveValor(form.DEXT[index], item, 5)"
                            >
                                <span class="fixed-width-span">{{ form.DEXT[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.DEXT[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.DEXT[index]" icon small @click="getHistorial(5,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.DEXT) }}</td>
                </tr>

                <tr>
                    <td>
                        <input
                            v-model="form2.SOL01"
                            :disabled="existeIdParametro(6) || action=='show'"
                            :class="{
                                'input-cell': true,
                            }"
                        >
                    </td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.SOL01[index] ?  style : '' ">
                            <v-edit-dialog v-if="form2.SOL01"
                                :return-value.sync="form.SOL01[index]"
			                    @save="saveValor(form.SOL01[index], item, 6)"
                            >
                                <span class="fixed-width-span">{{ form.SOL01[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.SOL01[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.SOL01[index]" icon small @click="getHistorial(6,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.SOL01) }}</td>
                </tr>

                <tr>
                    <td>
                        <input
                            v-model="form2.SOL02"
                            :disabled="existeIdParametro(7) || action=='show'"
                            :class="{
                                'input-cell': true,
                            }"
                        >
                    </td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.SOL02[index] ?  style : '' ">
                            <v-edit-dialog v-if="form2.SOL02"
                                :return-value.sync="form.SOL02[index]"
			                    @save="saveValor(form.SOL02[index], item, 7)"
                            >
                                <span class="fixed-width-span">{{ form.SOL02[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.SOL02[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.SOL02[index]" icon small @click="getHistorial(7,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.SOL02) }}</td>
                </tr>

                <tr>
                    <td>
                        <input
                            v-model="form2.SOL03"
                            :disabled="existeIdParametro(8) || action=='show'"
                            :class="{
                                'input-cell': true,
                            }"
                        >
                    </td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.SOL03[index] ?  style : '' ">
                            <v-edit-dialog v-if="form2.SOL03"
                                :return-value.sync="form.SOL03[index]"
			                    @save="saveValor(form.SOL03[index], item, 8)"
                            >
                                <span class="fixed-width-span">{{ form.SOL03[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-model="form.SOL03[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.SOL03[index]" icon small @click="getHistorial(8,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.SOL03) }}</td>
                </tr>

                <tr>
                    <td rowspan="5" class="vertical-text text-center bg-grey">Hemoderivados</td>
                    <td>Paquete Globular</td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.PG[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.PG[index]"
                                @save="saveValor(form.PG[index], item, 9)"
                            >
                                <span class="fixed-width-span">{{ form.PG[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.PG[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.PG[index]" icon small @click="getHistorial(9,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.PG) }}</td>
                </tr>

                <tr>
                    <td>Plasma Fresco Congelado</td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.PFC[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.PFC[index]"
                                @save="saveValor(form.PFC[index], item, 10)"
                            >
                                <span class="fixed-width-span">{{ form.PFC[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.PFC[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.PFC[index]" icon small @click="getHistorial(10,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.PFC) }}</td>
                </tr>

                <tr>
                    <td>
                        <input
                            v-model="form2.HEM01"
                            :disabled="existeIdParametro(11) || action=='show'"
                            :class="{
                                'input-cell': true,
                            }"
                        >
                    </td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.HEM01[index] ?  style : '' ">
                            <v-edit-dialog v-if="form2.HEM01"
                                :return-value.sync="form.HEM01[index]"
                                @save="saveValor(form.HEM01[index], item, 11)"
                            >
                                <span class="fixed-width-span">{{ form.HEM01[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.HEM01[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.HEM01[index]" icon small @click="getHistorial(11,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.HEM01) }}</td>
                </tr>

                <tr>
                    <td>
                        <input
                            v-model="form2.HEM02"
                            :disabled="existeIdParametro(12) || action=='show'"
                            :class="{
                                'input-cell': true,
                            }"
                        >
                    </td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.HEM02[index] ?  style : '' ">
                            <v-edit-dialog v-if="form2.HEM02"
                                :return-value.sync="form.HEM02[index]"
                                @save="saveValor(form.HEM02[index], item, 12)"
                            >
                                <span class="fixed-width-span">{{ form.HEM02[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.HEM02[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.HEM02[index]" icon small @click="getHistorial(12,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.HEM02) }}</td>
                </tr>

                <tr>
                    <td>
                        <input
                            v-model="form2.HEM03"
                            :disabled="existeIdParametro(13) || action=='show'"
                            :class="{
                                'input-cell': true,
                            }"
                        >
                    </td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.HEM03[index] ?  style : '' ">
                            <v-edit-dialog v-if="form2.HEM03"
                                :return-value.sync="form.HEM03[index]"
                                @save="saveValor(form.HEM03[index], item, 13)"
                            >
                                <span class="fixed-width-span">{{ form.HEM03[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                    v-model="form.HEM03[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.HEM03[index]" icon small @click="getHistorial(13,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.HEM03) }}</td>
                </tr>

                <tr class="text-center">
                    <td colspan="2">TRATAMIENTO</td>
                    <td v-for="(item, index) in turno" :key="index" :style="{ color: colorTurno(item) }">
                        <div :class="form.TRATVPA[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.TRATVPA[index]"
                                @save="saveValor(form.TRATVPA[index], item, 14)"
                            >
                                <span class="fixed-width-span">{{ form.TRATVPA[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.TRATVPA[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.TRATVPA[index]" icon small @click="getHistorial(14,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td>{{ totalParametro(form.TRATVPA) }}</td>
                </tr>

                <tr class="text-center">
                    <td colspan="2">NUTRICIÓN</td>
                    <td v-for="(item, index) in turno" :key="index" :style="{ color: colorTurno(item) }">
                        <div :class="form.NUTR[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.NUTR[index]"
                                @save="saveValor(form.NUTR[index], item, 15)"
                            >
                                <span class="fixed-width-span">{{ form.NUTR[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.NUTR[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.NUTR[index]" icon small @click="getHistorial(15,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td>{{ totalParametro(form.NUTR) }}</td>
                </tr>

                <tr class="text-center">
                    <td colspan="3">AGUA DE OXIDACIÓN
                        <v-switch v-for="(item, index) in turno" :key="index"
                            v-model="oxidacion[item]"
                            :label="item"
                            :disabled="action !='edit'"
                            v-if="paciente.EsAdulto"
                            hide-details="auto"
                            class="inline-switch"
                            @change="handleOxidacion(16, item)">
                        </v-switch>
                        <!--v-checkbox v-for="(item, index) in turno" :key="index"
                            class="inline-switch ml-2"
                            hide-details="auto"
                            :label="item" >
                        </v-checkbox-->
                    </td>
                    <!--td v-for="(item, index) in turno" :style="{ color: colorTurno(item) }">{{ form.H2OX[index] }}</td-->
                    <td v-for="(item, index) in turno" :key="index" :style="{ color: colorTurno(item) }">
                        <div :class="form.H2OX[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.H2OX[index]"
                                @save="saveValor(form.H2OX[index], item, 16)"
                            >
                                <span class="fixed-width-span">{{ form.H2OX[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.H2OX[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.H2OX[index]" icon small @click="getHistorial(16,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td>{{ totalParametro(form.H2OX) }}</td>
                </tr>

                <tr class="text-center">
                    <td colspan="3"><strong>TOTAL DE INGRESOS</strong></td>
                    <td :style="{ color: colorTurno('M') }">{{ totalesTurno[0]?.toFixed(2) }}</td>
                    <td :style="{ color: colorTurno('T') }">{{ totalesTurno[1]?.toFixed(2) }}</td>
                    <td :style="{ color: colorTurno('N') }">{{ totalesTurno[2]?.toFixed(2) }}</td>
                    <td>{{ totalIngreso?.toFixed(2) }}</td>
                </tr>

            </tbody>

        </table>

    </div>
</template>

<script>

export default {
    props: {
        atencion: { type: Object },
        balance: { type: Object },
        detalle: { type: Array, default: () => []},
        turnos: { type: Array, default: () => []},
        action: { type: String}
    },
    components: {

    },
    data() {
        return {

            form:  new Form({
                DIET: [],
                HIDR: [],
                TRATVOE: [],
                NACL: [],
                DEXT: [],
                SOL01: [],
                SOL02: [],
                SOL03: [],
                PG: [],
                PFC: [],
                HEM01: [],
                HEM02: [],
                HEM03: [],
                TRATVPA: [],
                NUTR: [],
                H2OX: [],

            }),

            form2: new Form({
                SOL01: null,
                SOL02: null,
                SOL03: null,

                HEM01: null,
                HEM02: null,
                HEM03: null,

            }),

            turno: ['M','T','N'],
            historial: [],
            style: 'd-inline-flex align-center',
            oxidacion: []
        }
    },

    mounted(){

        if(this.detalle.length>0) this.poblarDatos(this.detalle)
        if(this.existeIdParametro(16)){
            this.turno.forEach((value,index) => {
                this.oxidacion[value] = this.form.H2OX[index]
            })
        }
    },

    watch: {
        detalle(newVal){
            this.clearForm()
            if (newVal.length > 0) {
                this.poblarDatos(newVal)
            }
        }
    },

    computed: {

        totalesTurno(){
            const totalesPorTurno = this.detalle.reduce((acc, item) => {
            const { Turno, Total } = item;
            if (!acc[Turno]) {
                acc[Turno] = parseFloat(Total);
            } else {
                acc[Turno] += parseFloat(Total);
            }
            return acc;
            }, {});

            return totalesPorTurno
        },

        existeIdParametro() {
            return (idParametro) => {
                return this.detalle.some(item => item.IdParametro === idParametro);
            }
        },

        totalIngreso(){
            return Object.values(this.totalesTurno).reduce((acc, value) => acc + value, 0);
        },

        paciente(){
            return this.atencion.Paciente
        },

    },

    methods: {

        clearForm() {
            Object.keys(this.form).forEach(key => { //reset Form
                this.$set(this.form, key, [])
            })
            this.form2.reset()
        },

        totalParametro(data){
            let suma = data.reduce((acc, val) => acc + (parseFloat(val) || 0), 0)
            return suma == 0 ? '' : suma.toFixed(2)
        },

        async saveValor(valor,index,IdParametro){

            try {
                this.saving = true
                const { data } = await axios.post("/obstetricia/bHDetalle", {
                    IdAtencion: this.atencion.IdAtencion,
                    Valor : valor,
                    Turno: index,
                    IdParametro: IdParametro,
                    IdBalanceHidrico: this.balance?.IdBalanceHidrico,
                    Tipo: 'I',
                    ...this.form2.data()
                });
                this.$emit('update:detalle', data.data,'I')
                this.$toast('success', 'Valor registrado')

            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al guardar los datos')
            } finally {
                this.saving = false
            }
        },

        poblarDatos(data) {
            data.forEach(item => {
                this.$set(this.form[item.Codigo], item.Turno, parseFloat(item.Total));
                if (this.form2.hasOwnProperty(item.Codigo)) {
                    this.$set(this.form2, item.Codigo, item[item.Codigo]);
                }
            });

        },

        async getHistorial(IdParametro,Turno){
            try {

                this.historial = []
                const params = {
                    IdParametro: IdParametro,
                    IdBalanceHidrico: this.balance.IdBalanceHidrico,
                    Turno: Turno
                }
                const {data} = await axios.get("/obstetricia/parametroBh/historial-turno",{params})
                this.$emit('historial', data.data)

            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al obtener historial')
            }
            finally{
                //this.$refs.historial.loading = false
            }
        },

        colorTurno(codigo){
            let turno = this.turnos.find(turno => turno.Codigo == codigo)
            return turno?.Color
        },

        async handleOxidacion(IdParametro, turno=null){

            if(this.oxidacion[turno]){
                await this.detalleParametroAction(IdParametro, this.balance.IdBalanceHidrico, 'I', turno)

            }else await this.detalleParametroAction(IdParametro, this.balance.IdBalanceHidrico, 'I', turno, 'delete')

        },

        async detalleParametroAction(IdParametro, IdBalanceHidrico, tipo, turno, action='create'){
            try {
                const params = {
                    IdParametro: IdParametro,
                    IdBalanceHidrico: IdBalanceHidrico,
                    Peso: this.balance.Peso,
                    Tipo: tipo,
                    Turno: turno
                }
                let ruta = action == 'create' ? 'save' : 'delete';
                const {data} = await axios.get("/obstetricia/parametroBh/"+ruta,{params})
                this.$emit('update:detalle', data.data, tipo)
                this.dialog = false
                this.$toast('success', action == 'create' ? 'Valor registrado' : 'Registro eliminado')

            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al eliminar registro')
            }
        }

    }


}
</script>
<style scoped>
    .vertical-text {
        writing-mode: vertical-rl;
        text-orientation: mixed;
        word-break: break-word;
        width: 25px;
        white-space: normal;
        transform: rotate(180deg);
    }
    .form-celda {
        width: 12%;
    }

    .input-cell {
        width: 100% !important;
        outline: 0 !important;
    }
    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }
    .bg-grey {
        background: rgb(188, 188, 188);
    }
    .inline-switch {
        display: inline-flex;
        align-items: center;
        margin: 0px;
        margin-left: 2px;
        padding: 0px;
    }

    .inline-switch >>> label{
        margin: 0px;
    }

</style>
