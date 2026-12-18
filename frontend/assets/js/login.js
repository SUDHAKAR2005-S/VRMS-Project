
function togglePassword() {

    const password = document.getElementById("password");
    const button = document.getElementById("togglePassword");
    const eyeIcon = document.getElementById("eyeIcon");

    if (!password || !button || !eyeIcon) {
        return;
    }

    const isPassword = password.type === "password";

    password.type = isPassword ? "text" : "password";

    button.setAttribute(
        "aria-label",
        isPassword ? "Hide password" : "Show password"
    );

    button.setAttribute(
        "aria-pressed",
        isPassword ? "true" : "false"
    );

    if (isPassword) {

        eyeIcon.innerHTML = `
            <path d="M3 3L21 21"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"/>

            <path d="M10.6 5.2C11.1 5.1 11.5 5 12 5C18.5 5 22 12 22 12C21.4 13.2 20.5 14.3 19.4 15.2"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"/>

            <path d="M6.6 6.6C3.6 8.5 2 12 2 12S5.5 19 12 19C13.5 19 14.9 18.6 16.1 17.9"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"/>

            <path d="M9.9 9.9C8.8 11.1 8.9 12.9 10.1 14.1C11.3 15.3 13.1 15.2 14.1 14.1"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"/>
        `;

    } else {

        eyeIcon.innerHTML = `
            <path d="M2 12S5.5 5 12 5S22 12 22 12S18.5 19 12 19S2 12 2 12Z"
                stroke="currentColor"
                stroke-width="1.7"/>

            <circle cx="12" cy="12" r="3"
                stroke="currentColor"
                stroke-width="1.7"/>
        `;

    }

}
