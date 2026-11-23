export class HeaderButton {
    constructor(
        public readonly button : HTMLButtonElement,
        private readonly onClick : () => void
    )
    {
        button.addEventListener('click', this.onClick);
    }

    set active(value: boolean) {
        this.button.classList.toggle('active', value);
    }
}
