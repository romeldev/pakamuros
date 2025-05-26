<template>
    <div class="ma-5">

        <!-- <Concentimiento /> -->

        <FingerCapture
            @capture="handleCapture"
        />
        
    </div>
</template>

<script>
import Concentimiento from '@moduleFhir/components/Renhice/Consentimiento.vue';
import FingerCapture from '@common/FingerCapture.vue';
export default {
    components: {
        Concentimiento,
        FingerCapture
    },
    data() {
        return {
            loading: false,
            imageSrc: null,
        }
    },
    methods: {
        handleCapture(data) {
            console.log('Captured data:', data);
        }
    }
}
</script>