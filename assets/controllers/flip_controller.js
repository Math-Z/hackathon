import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        console.log("Flip controller connected");
        this.card = this.element.querySelector('.flip-card');

        this.onOver = this.onOver.bind(this);
        this.onLeave = this.onLeave.bind(this);

        this.element.addEventListener('mouseenter', this.onOver);
        this.element.addEventListener('mouseleave', this.onLeave);
    }

    disconnect() {
        this.element.removeEventListener('mouseenter', this.onOver);
        this.element.removeEventListener('mouseleave', this.onLeave);
    }

    onOver() {
        this.card.style.transform = 'rotateY(180deg)';
    }

    onLeave() {
        this.card.style.transform = 'rotateY(0deg)';
    }
}
