<template>
    <!-- <div class="d-flex justify-content-end"> -->
    <div class="mr-2">
        <label v-if="label"> {{ label }}</label>
        <label class="ml-2" v-if="labelFalse"> {{ labelFalse }}</label>
        <label class="switch mt-3">
            <input type="checkbox" v-model="valueCmp" @change="$emit('change', valueCmp)">
            <span class="slider round"></span>
        </label>
        <label class="ml-2" v-if="labelTrue">{{ labelTrue }}</label>
    </div>
</template>
<script>
export default {
    model: { prop: "value", event: "input" },
    props: {
        value: { type: Boolean, default: null },
        label: { type: String },
        labelFalse: { type: String },
        labelTrue: { type: String },
    },
    computed: {
        valueCmp: {
            get: function () {
                return this.value;
            },
            set: function (newValue) {
                this.$emit("input", newValue);
            },
        },
    },
}
</script>
<style scoped>
.switch {
    position: relative;
    display: inline-block;
    width: 40px;
    height: 20px;
}

/* Hide default HTML checkbox */
.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

/* The slider */
.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    -webkit-transition: .2s;
    transition: .2s;
}

.slider:before {
    position: absolute;
    content: "";
    height: 16px;
    width: 16px;
    left: 2px;
    bottom: 2px;
    background-color: white;
    -webkit-transition: .4s;
    transition: .4s;
}

input:checked+.slider {
    background-color: #2196F3;
}

input:focus+.slider {
    box-shadow: 0 0 1px #2196F3;
}

input:checked+.slider:before {
    -webkit-transform: translateX(20px);
    -ms-transform: translateX(20px);
    transform: translateX(20px);
}

/* Rounded sliders */
.slider.round {
    border-radius: 34px;
}

.slider.round:before {
    border-radius: 50%;
}
</style>
