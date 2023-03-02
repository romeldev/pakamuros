<template>
    <v-card outlined>
        <v-card-subtitle class="pa-2">{{title}}</v-card-subtitle>
        <!-- <pre>{{ parts }}</pre> -->
        <table border="0" width="100%">
            <tr v-for="(item, index) in parts" :key="index">
                <td class="text-center">{{item.index+1}}</td>
                <td>
                    <input type="search"
                        v-model="item.text"
                        :class="{
                            'input-cell': true,
                        }"
                        :readonly="readMode"
                        @keyup="handelKeyPress($event, item, index)"
                        :ref="'input-'+index"
                        :placeholder="'escribir...'"
                    >
                </td>
            </tr>
        </table>
    </v-card>
</template>

<script>
export default {
    props: {
        title: { type: String },
        value: { type: String },
        readMode: { type: Boolean },
    },

    data() {
        return {

            parts: [],
        }
    },

    watch: {
        value: {
            immediate: true,
            handler(value) {
                if(value===null) return
                this.parts = value.split('\n').map((text, index) => {
                    return {
                        text: text,
                        index: index,
                    }
                })
            }
        },

        parts: {
            deep: true,
            immediate: true,
            handler(value) {
                const text = value.map((item) => item.text).join('\n')
                // console.log('partText', text)
                this.$emit('input', text)
            }
        }
    },

    methods: {
        handelKeyPress(e, item, index) {
            console.log('handelKeyPress', {e, item, index})
            if(e.key=='Enter') {
                this.addLineaPrescripcion()
            }

            if(e.key=='Delete') {
                if(index < 1) return
                this.parts.splice(index, 1)
                this.$nextTick(() => {
                    this.$refs[`input-${index-1}`][0].focus()
                })
            }
        },

        addLineaPrescripcion(text=null) {
            if( this.readMode) return

            const index = this.parts.length

            this.parts.push({
                index: index,
                text: text,
            })

            this.$nextTick(() => {
                this.$refs[`input-${index}`][0].focus()
            })

            // this.$refs['input-'+index][0].focus()
        },
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;
        padding: 0 5px;
        /* text-align-last:center !important; */
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 0 0 2px 0!important;
        border-color: red !important
    }
</style>
