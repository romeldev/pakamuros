<template>
    <div>
        <v-card outlined flat>
            <v-card-text>
                <v-row no-gutters>
                    <v-col cols="12" v-for="(text, index) in lines" :key="index" class="d-flex">
                        
                        <span class="input-index">{{ index+1}}.</span>
                        <input type="text"
                            class="input-cell"
                            :ref="'input-'+index"
                            :value="text"
                            @input="handleInput($event, index)"
                            @keyup="handelKeyPress($event, index)"
                            :readonly="readonly"
                        >
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>

        <div class="v-text-field__details mx-2 mt-1" v-if="error">
            <div class="v-messages theme--light error--text" role="alert">
                <div class="v-messages__wrapper">
                    <div class="v-messages__message">
                        {{ errorMessages }}
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</template>

<script>
export default {
    props: [ 'value', 'readonly', 'firstword', 'error', 'errorMessages' ],

    computed: {
        lines: {
            get() {
                if(this.value===null || this.value===undefined) {
                    this.$emit('input', this._firstword)
                }else{
                    return this.value.split('\n')
                }
            },
            set(value) {
                this.$emit('input', value.join('\n'))
            }
        },

        _firstword() {
            return this.firstword?? ''
        }
    },

    methods: {
        handleInput(event, index) {
            this.lines[index] = event.target.value
            this.$emit('input', this.lines.join('\n'))
        },

        handelKeyPress(event, index) {

            if(this.readonly) return

            const items = JSON.parse(JSON.stringify(this.lines))

            if(event.key=='Enter') {

                items.splice(index+1, 0, '')
                this.lines = items

                this.$nextTick(() => {
                    this.$refs[`input-${index+1}`][0].focus()
                })
            }

            if(event.key=='Delete') {
                items.splice(index, 1)
                this.lines = items

                if(index>0){
                    this.$nextTick(() => {
                        this.$refs[`input-${index-1}`][0].focus()
                    })
                }else{
                    this.lines[index] = this._firstword
                    this.$emit('input', this.lines.join('\n'))
                }
            }
        },
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;
        flex-grow: 1;
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-index {
        width: 25px;
    }
</style>>
