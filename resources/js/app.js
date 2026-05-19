import './bootstrap';
import { AssetStorage } from './AssetStorage.js';
import Alpine from 'alpinejs';
import mask from '@alpinejs/mask';

Alpine.plugin(mask);

window.Alpine = Alpine;

window.AssetStorage = AssetStorage;

Alpine.start();
