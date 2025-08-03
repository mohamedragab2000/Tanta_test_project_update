<!-- components/Login.vue -->
<template>
  <div class="container-fluid vh-100 d-flex">
    <div class="row flex-grow-1 w-100">


      <div class="col-md-6 d-flex align-items-center justify-content-center p-0">
        <form class="w-75" autocomplete="off">
          <h2
            class="mb-5 text-center fw-bold display-6 text-primary border-bottom border-primary border-3 pb-3"
            style="letter-spacing: 2px;"
          >
            Welcome  back to Our App!
          </h2>

          <div class="mb-3">
            <input
              type="email"
              v-model="form.email"
              class="form-control form-control-lg rounded-3 border-2 shadow-sm"
              placeholder="User Email"
              required
            />
            <div v-if="errors.email" class="text-danger small mt-1">
              {{ errors.email[0] }}
            </div>
          </div>

          <div class="mb-3">
            <input
              type="password"
              autocomplete="off"
              v-model="form.password"
              class="form-control form-control-lg rounded-3 border-2 shadow-sm"
              placeholder="Password"
              required
            />
            <div v-if="errors.password" class="text-danger small mt-1">
              {{ errors.password[0] }}
            </div>
          </div>

          <div class="d-grid">
            <button
              type="button"
              class="btn btn-primary mt-4 btn-lg py-3 fw-bold rounded-3 shadow-lg"
              @click="submitForm"
              style="background: linear-gradient(135deg, #6a11cb, #2575fc); border: none;"
            >
              Login
            </button>
            <p class="text-center pt-4">
              Do you forget your passwored ?
              <router-link
                to="/login"
                class="text-decoration-none fw-semibold"
                >Change Password</router-link
              >
            </p>
          </div>
        </form>
      </div>

            <div
        class="col-md-6 d-flex align-items-center justify-content-center p-0 text-white"
        style="background: linear-gradient(to right, #8e2de2, #4a00e0); "
      >
        <div class="text-center px-4">
          <h1
            class="fw-bold mb-3"
            style="font-size: 3rem; letter-spacing: 2px; text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.3);"
          >
            DreamSoft
          </h1>
          <p
            style="font-size: 1.4rem; letter-spacing: 1px; opacity: 0.95;"
          >
            For Software Development
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Login',
  data() {
    return {
      form: {
        email: '',
        password: '',
      },
      errors: {},
    };
  },
  watch: {
    'form.email'(value) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(value)) {
      this.errors.email = ['Please enter a valid email address.'];
    } else {
      this.errors.email = null;
    }
  },
    'form.password'(value) {
      if (this.errors.password) this.errors.password = null;
    },
    'form.role'(value) {
      if (this.errors.role) this.errors.role = null;
    },
  },
  methods: {async submitForm() {
  try {
    const response = await fetch('http://localhost:8000/api/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(this.form),
    });

    const data = await response.json();

    if (response.ok) {
      localStorage.setItem('token', data.token);


      localStorage.setItem('user', JSON.stringify(data.user));


      this.$router.push('/profile');
    } else {
      this.errors = data.errors || {};
      console.error('Login failed:', data);
    }
  } catch (error) {
    console.error('Unexpected error:', error);
  }
}

  },
};
</script>
