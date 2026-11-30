<?php

declare(strict_types=1);

namespace Hwkdo\IntranetAppDokumente;

use Hwkdo\IntranetAppBase\Data\NotificationTypeDefinition;
use Hwkdo\IntranetAppBase\Data\SearchActionDefinition;
use Hwkdo\IntranetAppBase\Interfaces\DashboardWidgetProviderInterface;
use Hwkdo\IntranetAppBase\Interfaces\IntranetAppInterface;
use Hwkdo\IntranetAppBase\Interfaces\ProvidesBackgroundActivitiesInterface;
use Hwkdo\IntranetAppBase\Interfaces\ProvidesDashboardWidgetsInterface;
use Hwkdo\IntranetAppBase\Interfaces\ProvidesNotificationsInterface;
use Hwkdo\IntranetAppBase\Interfaces\ProvidesSearchActionsInterface;
use Hwkdo\IntranetAppBase\Interfaces\ProvidesSearchInterface;
use Hwkdo\IntranetAppBase\Interfaces\ProvidesTasksInterface;
use Hwkdo\IntranetAppBase\Interfaces\SearchSourceInterface;
use Hwkdo\IntranetAppBase\Interfaces\TaskProviderInterface;
use Hwkdo\IntranetAppDokumente\Background\DokumenteBackgroundActivities;
use Hwkdo\IntranetAppDokumente\Dashboard\DokumenteDashboardWidgetProvider;
use Hwkdo\IntranetAppDokumente\Data\AppSettings;
use Hwkdo\IntranetAppDokumente\Search\DocumentsSearchSource;
use Hwkdo\IntranetAppDokumente\Tasks\DocumentReviewTaskProvider;
use Hwkdo\IntranetAppDokumente\Tasks\PendingAcknowledgmentTaskProvider;
use Illuminate\Support\Collection;

class IntranetAppDokumente implements IntranetAppInterface, ProvidesBackgroundActivitiesInterface, ProvidesDashboardWidgetsInterface, ProvidesNotificationsInterface, ProvidesSearchActionsInterface, ProvidesSearchInterface, ProvidesTasksInterface
{
    public static function app_name(): string
    {
        return 'Dokumente';
    }

    public static function app_icon(): string
    {
        return 'document-text';
    }

    public static function identifier(): string
    {
        return 'dokumente';
    }

    public static function roles_admin(): Collection
    {
        return collect(config('intranet-app-dokumente.roles.admin'));
    }

    public static function roles_user(): Collection
    {
        return collect(config('intranet-app-dokumente.roles.user'));
    }

    public static function userSettingsClass(): ?string
    {
        return null;
    }

    public static function appSettingsClass(): ?string
    {
        return AppSettings::class;
    }

    public static function mcpServers(): array
    {
        return [];
    }

    /**
     * @return array<class-string<TaskProviderInterface>>
     */
    public static function taskProviders(): array
    {
        return [
            PendingAcknowledgmentTaskProvider::class,
            DocumentReviewTaskProvider::class,
        ];
    }

    public static function notificationTypes(): array
    {
        return [
            new NotificationTypeDefinition(
                key: 'dokumente.acknowledgment_required',
                label: 'Kenntnisnahme erforderlich',
                appIdentifier: self::identifier(),
                appName: self::app_name(),
                description: 'Ein Dokument erfordert Ihre Kenntnisnahme per Passwortbestätigung.',
                mandatory: true,
                defaultChannels: ['inbox', 'mail'],
                requiredChannels: ['mail'],
            ),
            new NotificationTypeDefinition(
                key: 'dokumente.review_required',
                label: 'Dokument prüfen',
                appIdentifier: self::identifier(),
                appName: self::app_name(),
                description: 'Ein Dokument muss geprüft werden (verlängern, aktualisieren oder löschen).',
                mandatory: true,
                requiredChannels: ['mail'],
            ),
        ];
    }

    /**
     * @return list<class-string<SearchSourceInterface>>
     */
    public static function searchSources(): array
    {
        return [
            DocumentsSearchSource::class,
        ];
    }

    public static function searchActions(): array
    {
        return [
            new SearchActionDefinition(
                key: 'dokumente.kenntnisnahme',
                title: 'Kenntnisnahme',
                keywords: [
                    'kenntnisnahme',
                    'zur kenntnisnahme',
                    'dokumente kenntnisnahme',
                    'kenntnis nehmen',
                ],
                routeName: 'apps.dokumente.kenntnisnahme',
                appIdentifier: self::identifier(),
                appName: self::app_name(),
                icon: 'clipboard-document-check',
                permission: 'see-app-dokumente',
                subtitle: self::app_name(),
                sort: 80,
            ),
            new SearchActionDefinition(
                key: 'dokumente.chat',
                title: 'KI-Chat',
                keywords: [
                    'ki chat',
                    'ki-chat',
                    'dokumente chat',
                    'dokumente fragen',
                    'chat',
                ],
                routeName: 'apps.dokumente.chat',
                appIdentifier: self::identifier(),
                appName: self::app_name(),
                icon: 'chat-bubble-left-right',
                permission: 'allow_ai_usage',
                subtitle: self::app_name(),
                sort: 90,
            ),
            new SearchActionDefinition(
                key: 'dokumente.lightrag',
                title: 'LightRAG',
                keywords: [
                    'lightrag',
                    'rag',
                    'light rag',
                    'dokumente lightrag',
                    'dokumente rag',
                ],
                routeName: 'apps.dokumente.admin.index',
                appIdentifier: self::identifier(),
                appName: self::app_name(),
                icon: 'circle-stack',
                permission: 'manage-app-dokumente',
                subtitle: self::app_name(),
                sort: 100,
                queryParameters: ['tab' => 'lightrag'],
            ),
        ];
    }

    public static function backgroundActivities(): array
    {
        return DokumenteBackgroundActivities::definitions();
    }

    /**
     * @return array<class-string<DashboardWidgetProviderInterface>>
     */
    public static function dashboardWidgetProviders(): array
    {
        return [
            DokumenteDashboardWidgetProvider::class,
        ];
    }
}
