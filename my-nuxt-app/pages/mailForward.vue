<template>
  <div
    class="d-flex justify-content-center align-items-center min-vh-100"
    style="background: linear-gradient(to right, #8e2de2, #4a00e0);"
  >
    <div class="card shadow-lg border-0" style="max-width: 500px; width: 100%;">
      <div class="card-body p-2 p-md-5 text-center">
        <div
          class="rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
          style="width: 100px; height: 100px; background: linear-gradient(to right, #8e2de2, #4a00e0);"
        >
          <i class="bi bi-check-circle-fill text-white" style="font-size: 3rem;"></i>
        </div>

        <h1 class="h2 fw-bold mb-4 text-grey">Check Your Email</h1>

        <div
          class="alert d-flex mb-4"
          style="background-color: #f0e6ff; border-color: #d9c6ff; color: #5a3d8a;"
        >
          <div>
            <p class="mb-1 fw-medium">We've sent you a verification link.</p>
            <p class="mb-0 small">Please check your inbox to verify your email address.</p>
          </div>
        </div>


        <div v-if="!endTimer" class="fw-bold fs-5 text-dark">
          Time left: {{ timeValue }} seconds
        </div>


        <div v-if="endTimer" class="text-dark fw-bold">
          Time is Ended. Try Again.
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      timeValue: 60,
      timer: null,
      endTimer: false,
    };
  },
  methods: {
    startTimer() {
      this.timer = setInterval(() => {
        if (this.timeValue <= 0) {
          this.stopTimer();
          this.endTimer = true;
        } else {
          this.timeValue--;
        }
      }, 1000);
    },
    stopTimer() {
      clearInterval(this.timer);
      this.timer = null;
    },
  },

   mounted() {
    this.startTimer();
  }
};
</script>
