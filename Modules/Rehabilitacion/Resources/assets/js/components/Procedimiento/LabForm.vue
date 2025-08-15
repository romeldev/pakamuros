<template>
    <v-card-text class="pt-0">
        <v-row class="mt-1">
            <!-- campo lab 1 -->
            <v-col cols="12" sm="4" v-if="!isLabNumeric(form.IdHisLab)">
                <v-autocomplete
                    dense outlined
                    :readonly="readonly" :clearable="clearable"
                    :items="meta.hisLab"
                    label="Lab 1"
                    v-model="form.IdHisLab"
                    hide-details="auto"
                    :error="form.errors.has('IdHisLab')"
                    :error-messages="form.errors.get('IdHisLab')"
                    
                />
            </v-col>
            <v-col cols="12" sm="4" v-if="isLabNumeric(form.IdHisLab)">
                <v-text-field
                    label="Número Lab 1"
                    type="number"
                    v-model="form.LabNumeric"
                    hide-details="auto"
                    dense outlined
                    :readonly="readonly" :clearable="clearable"
                    :error="form.errors.has('LabNumeric')"
                    :error-messages="form.errors.get('LabNumeric')" 
                    :append-icon="clearable ? 'mdi-close-circle-outline' : undefined"
                    @click:append="removeTypeNumeric(1)" 
                ><template v-slot:append>
                                    <span class="mt-1" style="color: red">[{{ lab }}]</span>
                                </template></v-text-field>
            </v-col>

            <!-- campo lab 2 -->
            <v-col cols="12" sm="4" v-if="!isLabNumeric(form.IdHisLab2)">
                <v-autocomplete dense outlined
                    :items="meta.hisLab"
                    label="Lab 2"
                    :readonly="readonly" :clearable="clearable"
                    v-model="form.IdHisLab2"
                    hide-details="auto"
                    :error="form.errors.has('IdHisLab2')"
                    :error-messages="form.errors.get('IdHisLab2')"
                >
                </v-autocomplete>
            </v-col>
            <v-col cols="12" sm="4" v-if="isLabNumeric(form.IdHisLab2)">
                <v-text-field
                    label="Número Lab 2"
                    type="number"
                    v-model="form.Lab2Numeric"
                    hide-details="auto"
                    dense outlined
                    :readonly="readonly" :clearable="clearable"
                    :error="form.errors.has('Lab2Numeric')"
                    :error-messages="form.errors.get('Lab2Numeric')" 
                    :append-icon="clearable ? 'mdi-close-circle-outline' : undefined"
                    @click:append="removeTypeNumeric(2)" 
                />
            </v-col>

            <!-- campo lab 3 -->
            <v-col cols="12" sm="4" v-if="!isLabNumeric(form.IdHisLab3)">
                <v-autocomplete dense outlined
                    :items="meta.hisLab"
                    label="Lab 3" :readonly="readonly" :clearable="clearable"
                    v-model="form.IdHisLab3"
                    hide-details="auto"
                    :error="form.errors.has('IdHisLab3')"
                    :error-messages="form.errors.get('IdHisLab3')"
                >
                </v-autocomplete>
            </v-col>
            <v-col cols="12" sm="4" v-if="isLabNumeric(form.IdHisLab3)">
                <v-text-field
                    label="Número Lab 3"
                    type="number"
                    v-model="form.Lab3Numeric"
                    hide-details="auto"
                    dense outlined
                    :readonly="readonly" :clearable="clearable"
                    :error="form.errors.has('Lab3Numeric')"
                    :error-messages="form.errors.get('Lab3Numeric')" 
                    :append-icon="clearable ? 'mdi-close-circle-outline' : undefined"
                    @click:append="removeTypeNumeric(3)" 
                />
            </v-col>
        </v-row>
    </v-card-text>
</template>

<script>

export default {
    props: {
        form: { type: Object },
        meta: { type: Object},
        // readonly: {type: Boolean},
        clearable: {type: Boolean},
        lab: {type: Number}
    },

    components: {
        
    },

    data() {
        return {

            COD_LAB_NUMERICO: 999999
        }
    },

    created(){
    },

    methods: {
        isLabNumeric(IdHisLab){ 
            return this.meta.hisLab.find(item => item.value == IdHisLab)?.data.Codigo == this.COD_LAB_NUMERICO
        },
        removeTypeNumeric(lab){

            switch (lab) {
                case 1:
                    this.form.IdHisLab = null
                    this.form.LabNumeric = null
                    break
                case 2:
                    this.form.IdHisLab2 = null
                    this.form.Lab2Numeric = null
                    break
                case 3:
                    this.form.IdHisLab3 = null
                    this.form.Lab3Numeric = null
                    break
                default:
                    break;
            }
        }
    }
}
</script>

<style></style>
