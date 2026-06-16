<?php
/**
 * Этот файл является частью модуля веб-приложения RosGear.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

namespace Rg\Frontend\Rss\Controller;

use Ge;
use Ge\Helper\Url;
use Ge\Http\Response;
use Rg\Frontend\Rss\Model\Feed;
use Ge\Mvc\Controller\Controller;
use Ge\Exception\ModuleNotDefinedException;

/**
 * Контроллер вывода ленты (канала).
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Frontend\Rss\Controller
 * @since 1.0
 */
class IndexController extends Controller
{
    /**
     * Действие "index" выводит указанный в запросе ленту (канал).
     * 
     * @return Response|string
     */
    public function indexAction(): Response|string
    {
        /** @var string $name Формат ленты (канала) */
        $format = Feed::FORMAT_RSS;
        /** @var string $channel Идентификатор ленты (канала) */
        $channel = Ge::$app->router->get('slug', '');
        // если канал не указан явно
        if (empty($channel)) {
            /** @var string $extension Расширение файла (foobar.atom => atom) */
            $extension = Ge::$app->urlManager->getExtension();
            if ($extension === 'atom') {
                $channel = Ge::$app->urlManager->getBasename();
                $format = Feed::FORMAT_ATOM;
            }
        }
        // если не удалось определить идентификатор канала
        if (empty($channel)) {
            return $this->render('@theme:views/pages/404');
        }

        // проверка кэша ленты
        if (Feed::hasCache($channel, $format)) {
            /** @var false|string $cache */
            $cache = Feed::getCache($channel, $format);
            if ($cache !== false) {
                /** @var Response $response */
                $response = $this->getResponse(Response::FORMAT_XML);
                return $response->setContent($cache);
            } else {
                Ge::debug('Error', ['error' => 'Cannot read cache from file "' . Feed::getCacheFile($channel, $format) . '"']);
            }
        }

        /** @var string $feedName Имя формата ленты (канала): 'RSS' => 'RssFeed' */
        $feedName = Feed::getFeedName($format);

        /** @var null|\Rg\Backend\RssFeeds\Model\Feed $dataFeed */
        $dataFeed = Ge::$app->modules->getModel($feedName, 'rg.be.rss_feeds');
        if ($dataFeed === null) {
            if (GE_MODE_PRO)
                return $this->render('@theme:views/pages/404');
            else {
                Ge::debug('Error', ['error' => sprintf('Cannot read model "%s" from module "%s"', $feedName, 'rg.be.rss_feeds')]);
                throw new ModuleNotDefinedException('rg.be.rss_feeds');
            }
        }

        /** @var null|\Rg\Backend\RssFeeds\Model\Feed $dataFeed */
        $dataFeed = $dataFeed->get($channel);
        // если канал существует и доступен
        if ($dataFeed && $dataFeed->isEnabled()) {
            /** @var \Rg\Frontend\Rss\Model\Feed $feed */
            $feed = $this->getModel($feedName, [
                'published'  => $dataFeed->published,
                'channel'    => $channel,
                'caching'    => $dataFeed->caching,
                'language'   => $dataFeed->getLanguage(),
                'url'        => Url::to(Ge::alias('@requestUri')),
                'constructs' => $dataFeed->getConstructs(),
                'items'      => $dataFeed->getItems()
            ]);

            /** @var Response $response */
            $response = $this->getResponse(Response::FORMAT_XML);
            return $response->setContent($feed->run());
        } else
            return $this->render('@theme:views/pages/404');
    }
}
