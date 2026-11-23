import { HeaderButton } from './components/HeaderButton';
import { Content } from './Content';
export class MainController {
  constructor(
    private activeContent : Content,
    private activeButton : HeaderButton) {
      this.activeContent.show();
      this.activeButton.active = true;
  }
  setActivePage(content : Content, button: HeaderButton) {
    this.activeContent.hide();
    this.activeContent = content;
    this.activeContent.show();
    this.activeButton.active = false;
    this.activeButton = button;
    this.activeButton.active = true;
  }
}
