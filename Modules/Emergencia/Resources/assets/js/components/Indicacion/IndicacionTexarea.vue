<template>
    <div>
        <div class="custom-text">
            {{ internalValue }}
        </div>
        <div>
            <v-textarea
                rows="1"
                dense
                outlined
                auto-grow
                v-model="internalValue"
                hide-details="auto"
            ></v-textarea>
        </div>
    </div>
</template>

<script>
export default {

    props: {
        value: { type: String },
    },

    computed: {
        internalValue: {
            get() {
                return this.value
            },
            set(value) {
                this.$emit('input', value)
            }
        }
    }

}
</script>

<style scoped>

.custom-text {
    border: 1px solid #c5c5c5;
    padding: 12px;
    border-radius: 4px;
    background-color: #f5f5f5;
    margin-bottom: 5px;
    text-align: start;
}

</style>