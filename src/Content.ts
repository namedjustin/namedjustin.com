export class Content {
  constructor(
    public readonly content : HTMLElement
  ) {}

  show() {
    this.content.hidden = false;
  }

  hide() {
    this.content.hidden = true;
  }
}
