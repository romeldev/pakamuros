<template>
    <div>
        <table width="100%" border="1">
            <thead>
                <tr class="text-center bg-grey">
                    <th colspan="6">EGRESOS</th>
                </tr>
                <tr class="text-center bg-grey">
                    <th style="width: 55%;" colspan="2"></th>
                    <th v-for="(item, index) in turno" :key="index" class="form-celda">{{ item }}</th>
                    <th class="form-celda">TOTAL</th>
                </tr>
            </thead>
            <tbody>

                <tr class="text-center">
                    <td colspan="2">DIURESIS</td>
                    <td v-for="(item, index) in turno" :key="index" :style="{ color: colorTurno(item) }">
                        <div :class="form.DIUR[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.DIUR[index]"
                                @save="saveValor(form.DIUR[index], item, 17)"
                            >
                                <span class="fixed-width-span">{{ form.DIUR[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.DIUR[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.DIUR[index]" icon small @click="getHistorial(17,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td>{{ totalParametro(form.DIUR) }}</td>
                </tr>

                <tr class="text-center">
                    <td colspan="2">DEPOSICIÓN</td>
                    <td v-for="(item, index) in turno" :key="index" :style="{ color: colorTurno(item) }">
                        <div :class="form.DEP[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.DEP[index]"
                                @save="saveValor(form.DEP[index], item, 18)"
                            >
                                <span class="fixed-width-span">{{ form.DEP[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.DEP[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.DEP[index]" icon small @click="getHistorial(18,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td>{{ totalParametro(form.DEP) }}</td>
                </tr>

                <tr class="text-center">
                    <td colspan="2">VÓMITO</td>
                    <td v-for="(item, index) in turno" :key="index" :style="{ color: colorTurno(item) }">
                        <div :class="form.VOM[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.VOM[index]"
                                @save="saveValor(form.VOM[index], item, 19)"
                            >
                                <span class="fixed-width-span">{{ form.VOM[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.VOM[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.VOM[index]" icon small @click="getHistorial(19,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td>{{ totalParametro(form.VOM) }}</td>
                </tr>

                <tr class="text-center">
                    <td colspan="2">ASPIRACIÓN</td>
                    <td v-for="(item, index) in turno" :key="index" :style="{ color: colorTurno(item) }">
                        <div :class="form.ASP[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.ASP[index]"
                                @save="saveValor(form.ASP[index], item, 20)"
                            >
                                <span class="fixed-width-span">{{ form.ASP[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.ASP[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.ASP[index]" icon small @click="getHistorial(20,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td>{{ totalParametro(form.ASP) }}</td>
                </tr>

                <tr>
                    <td style="width: 8%;" rowspan="4" class="vertical-text text-center bg-grey">DRENAJE</td>
                    <td>
                        <input
                            v-model="form2.DRE01"
                            :disabled="existeIdParametro(21) || action=='show'"
                            :class="{
                                'input-cell': true,
                            }"
                        >
                    </td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.DRE01[index] ?  style : '' ">
                            <v-edit-dialog v-if="form2.DRE01"
                                :return-value.sync="form.DRE01[index]"
                                @save="saveValor(form.DRE01[index], item, 21)"
                            >
                                <span class="fixed-width-span">{{ form.DRE01[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.DRE01[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.DRE01[index]" icon small @click="getHistorial(21,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.DRE01) }}</td>
                </tr>

                <tr>
                    <td>
                        <input
                            v-model="form2.DRE02"
                            :disabled="existeIdParametro(22) || action=='show'"
                            :class="{
                                'input-cell': true,
                            }"
                        >
                    </td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.DRE02[index] ?  style : '' ">
                            <v-edit-dialog v-if="form2.DRE02"
                                :return-value.sync="form.DRE02[index]"
                                @save="saveValor(form.DRE02[index], item, 22)"
                            >
                                <span class="fixed-width-span">{{ form.DRE02[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.DRE02[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.DRE02[index]" icon small @click="getHistorial(22,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.DRE02) }}</td>
                </tr>

                <tr>
                    <td>
                        <input
                            v-model="form2.DRE03"
                            :disabled="existeIdParametro(23) || action=='show'"
                            :class="{
                                'input-cell': true,
                            }"
                        >
                    </td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.DRE03[index] ?  style : '' ">
                            <v-edit-dialog v-if="form2.DRE03"
                                :return-value.sync="form.DRE03[index]"
                                @save="saveValor(form.DRE03[index], item, 23)"
                            >
                                <span class="fixed-width-span">{{ form.DRE03[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.DRE03[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.DRE03[index]" icon small @click="getHistorial(23,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.DRE03) }}</td>
                </tr>

                <tr>
                    <td>
                        <input
                            v-model="form2.DRE04"
                            :disabled="existeIdParametro(24) || action=='show'"
                            :class="{
                                'input-cell': true,
                            }"
                        >
                    </td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.DRE04[index] ?  style : '' ">
                            <v-edit-dialog v-if="form2.DRE04"
                                :return-value.sync="form.DRE04[index]"
                                @save="saveValor(form.DRE04[index], item, 24)"
                            >
                                <span class="fixed-width-span">{{ form.DRE04[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-model="form.DRE04[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.DRE04[index]" icon small @click="getHistorial(24,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.DRE04) }}</td>
                </tr>

                <tr>
                    <td style="font-size: 11px;" rowspan="3" class="vertical-text text-center bg-grey">OTROS <br> EGRESOS</td>
                    <td>
                        <input
                            v-model="form2.OE01"
                            :disabled="existeIdParametro(25) || action=='show'"
                            :class="{
                                'input-cell': true,
                            }"
                        >
                    </td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.OE01[index] ?  style : '' ">
                            <v-edit-dialog v-if="form2.OE01"
                                :return-value.sync="form.OE01[index]"
                                @save="saveValor(form.OE01[index], item, 25)"
                            >
                                <span class="fixed-width-span">{{ form.OE01[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-model="form.OE01[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.OE01[index]" icon small @click="getHistorial(25,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.OE01)}}</td>
                </tr>

                <tr>
                    <td>
                        <input
                            v-model="form2.OE02"
                            :disabled="existeIdParametro(26) || action=='show'"
                            :class="{
                                'input-cell': true,
                            }"
                        >
                    </td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.OE02[index] ?  style : '' ">
                            <v-edit-dialog v-if="form2.OE02"
                                :return-value.sync="form.OE02[index]"
                                @save="saveValor(form.OE02[index], item, 26)"
                            >
                                <span class="fixed-width-span">{{ form.OE02[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.OE02[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.OE02[index]" icon small @click="getHistorial(26,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.OE02) }}</td>
                </tr>

                <tr>
                    <td>
                        <input
                            v-model="form2.OE03"
                            :disabled="existeIdParametro(27) || action=='show'"
                            :class="{
                                'input-cell': true,
                            }"
                        >
                    </td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.OE03[index] ?  style : '' ">
                            <v-edit-dialog v-if="form2.OE03"
                                :return-value.sync="form.OE03[index]"
                                @save="saveValor(form.OE03[index], item, 27)"
                            >
                                <span class="fixed-width-span">{{ form.OE03[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-model="form.OE03[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.OE03[index]" icon small @click="getHistorial(27,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.OE03) }}</td>
                </tr>

                <tr>
                    <td style="font-size: 11px;" rowspan="5" class="vertical-text text-center bg-grey">PERDIDAS<br>INSENSIBLES</td>
                    <td>Basales
                        <v-switch v-for="(item, index) in turno" :key="index"
                            v-model="basales[item]"
                            :label="item"
                            :disabled="action !='edit'"
                            v-if="paciente.EsAdulto || paciente.EsPediatrico"
                            hide-details="auto"
                            class="inline-switch"
                            @change="handleBasales(28, item)">
                        </v-switch>
                    </td>
                    <!--td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        {{ form.BAS[index]}}
                    </td-->
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.BAS[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.BAS[index]"
                                @save="saveValor(form.BAS[index], item, 28)"
                            >
                                <span class="fixed-width-span">{{ form.BAS[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.BAS[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.BAS[index]" icon small @click="getHistorial(28,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.BAS) }}</td>
                </tr>

                <tr>
                    <td>Fiebre/Febrícula</td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.FIFE[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.FIFE[index]"
                                @save="saveValor(form.FIFE[index], item, 29)"
                            >
                                <span class="fixed-width-span">{{ form.FIFE[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.FIFE[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.FIFE[index]" icon small @click="getHistorial(29,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.FIFE) }}</td>
                </tr>

                <tr>
                    <td>Taquipnea</td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.TAQP[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.TAQP[index]"
                                @save="saveValor(form.TAQP[index], item, 30)"
                            >
                                <span class="fixed-width-span">{{ form.TAQP[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.TAQP[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.TAQP[index]" icon small @click="getHistorial(30,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.TAQP) }}</td>
                </tr>

                <tr>
                    <td>VM/Traqueotomía</td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.VMTRAQ[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.VMTRAQ[index]"
                                @save="saveValor(form.VMTRAQ[index], item, 31)"
                            >
                                <span class="fixed-width-span">{{ form.VMTRAQ[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.VMTRAQ[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.VMTRAQ[index]" icon small @click="getHistorial(31,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.VMTRAQ) }}</td>
                </tr>

                <tr>
                    <td>Sudoración/Diaforesis</td>
                    <td v-for="(item, index) in turno" :key="index" class="text-center" :style="{ color: colorTurno(item) }">
                        <div :class="form.DIAF[index] ?  style : '' ">
                            <v-edit-dialog
                                :return-value.sync="form.DIAF[index]"
                                @save="saveValor(form.DIAF[index], item, 32)"
                            >
                                <span class="fixed-width-span">{{ form.DIAF[index] }}</span>
                                <template v-slot:input>
                                    <v-text-field
                                        v-if="action=='edit'"
                                        v-model="form.DIAF[index]"
                                        single-line
                                        counter outlined dense
                                        type="Number"
                                    ></v-text-field>
                                </template>
                            </v-edit-dialog>
                            <v-btn v-if="form.DIAF[index]" icon small @click="getHistorial(32,item)">
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>
                        </div>
                    </td>
                    <td class="text-center">{{ totalParametro(form.DIAF) }}</td>
                </tr>

                <tr class="text-center">
                    <td colspan="2"><strong>TOTAL DE EGRESOS</strong></td>
                    <td :style="{ color: colorTurno('M') }">{{ totalesTurno[0]?.toFixed(2) }}</td>
                    <td :style="{ color: colorTurno('T') }">{{ totalesTurno[1]?.toFixed(2) }}</td>
                    <td :style="{ color: colorTurno('N') }">{{ totalesTurno[2]?.toFixed(2) }}</td>
                    <td>{{ totalEgreso?.toFixed(2) }}</td>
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

    data() {
        return {

            form:  new Form({
                DIUR: [],
                DEP: [],
                VOM: [],
                ASP: [],
                DRE01: [],
                DRE02: [],
                DRE03: [],
                DRE04: [],
                OE01: [],
                OE02: [],
                OE03: [],
                BAS: [],
                FIFE: [],
                TAQP: [],
                VMTRAQ: [],
                DIAF: [],

            }),

            form2: new Form({
                DRE01: null,
                DRE02: null,
                DRE03: null,
                DRE04: null,

                OE01: null,
                OE02: null,
                OE03: null,

            }),

            turno: ['M','T','N'],
            historial: [],
            style: 'd-inline-flex align-center',
            basales: [],
        }
    },

    mounted(){
        if(this.detalle.length>0) this.poblarDatos(this.detalle);
        if(this.existeIdParametro(28)){
            this.turno.forEach((value,index) => {
                this.basales[value] = this.form.BAS[index]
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

        totalEgreso(){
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
                    Tipo: 'E',
                    ...this.form2.data()
                });
                this.$emit('update:detalle', data.data,'E')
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
                //this.$refs.historial2.loading = false
            }
        },

        colorTurno(codigo){
            const turno = this.turnos.find(turno => turno.Codigo == codigo)
            // return turno.Color
            return turno ? turno.Color : ''

        },

        async handleBasales(IdParametro, turno=null){

            if(this.basales[turno]){
                await this.detalleParametroAction(IdParametro, this.balance.IdBalanceHidrico, 'E', turno)

            }else await this.detalleParametroAction(IdParametro, this.balance.IdBalanceHidrico, 'E', turno, 'delete')

        },

        async detalleParametroAction(IdParametro, IdBalanceHidrico, tipo, turno, action='create'){
            try {
                const params = {
                    IdParametro: IdParametro,
                    IdBalanceHidrico: IdBalanceHidrico,
                    Peso: this.balance.Peso,
                    Tipo: tipo,
                    Sc: this.balance.Sc,
                    Turno: turno,
                    EsPediatrico: this.paciente.EsPediatrico,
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
