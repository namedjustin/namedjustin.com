import './style.css';
import { HeaderButton } from './components/HeaderButton';
import { Content } from './Content';
import { MainController } from './MainController';

const pages = {
  home: 
  {
    content: new Content(document.getElementById('home') as HTMLElement),
    button: new HeaderButton(
      document.getElementById('homebutton') as HTMLButtonElement,
      () => mainController.setActivePage(pages.home.content, pages.home.button))
  },
  games:
  {
    content: new Content(document.getElementById('games') as HTMLElement),
    button: new HeaderButton(
      document.getElementById('gamesbutton') as HTMLButtonElement,
      () => mainController.setActivePage(pages.games.content, pages.games.button))
  },
  blog:
  {
    content: new Content(document.getElementById('blog') as HTMLElement),
    button: new HeaderButton(
      document.getElementById('blogbutton') as HTMLButtonElement,
      () => mainController.setActivePage(pages.blog.content, pages.blog.button))
  },
  daily:
  {
    content: new Content(document.getElementById('daily') as HTMLElement),
    button: new HeaderButton(
      document.getElementById('dailybutton') as HTMLButtonElement,
      () => mainController.setActivePage(pages.daily.content, pages.daily.button))
  }
}

const mainController = new MainController(pages.home.content, pages.home.button);
