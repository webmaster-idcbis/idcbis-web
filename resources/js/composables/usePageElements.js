import { markRaw } from 'vue'
import TextElement from '../components/elements/TextElement.vue'
import ImageElement from '../components/elements/ImageElement.vue'
import ButtonElement from '../components/elements/ButtonElement.vue'
import CardElement from '../components/elements/CardElement.vue'
import AlertElement from '../components/elements/AlertElement.vue'
import BadgeElement from '../components/elements/BadgeElement.vue'
import ModalElement from '../components/elements/ModalElement.vue'
import FormElement from '../components/elements/FormElement.vue'
import TableElement from '../components/elements/TableElement.vue'
import NavbarElement from '../components/elements/NavbarElement.vue'
import CarouselElement from '../components/elements/CarouselElement.vue'
import ContainerElement from '../components/elements/ContainerElement.vue'
import HtmlElement from '../components/elements/HtmlElement.vue'
import HeadingElement from '../components/elements/HeadingElement.vue'
import SpacerElement from '../components/elements/SpacerElement.vue'
import DividerElement from '../components/elements/DividerElement.vue'
import HeroBlockElement from '../components/elements/HeroBlockElement.vue'
import VideoElement from '../components/elements/VideoElement.vue'
import ListElement from '../components/elements/ListElement.vue'
import QuoteElement from '../components/elements/QuoteElement.vue'
import IdcbisHeroElement from '../components/elements/idcbis/IdcbisHeroElement.vue'
import IdcbisServicesElement from '../components/elements/idcbis/IdcbisServicesElement.vue'
import IdcbisStatsElement from '../components/elements/idcbis/IdcbisStatsElement.vue'
import IdcbisAudiencesElement from '../components/elements/idcbis/IdcbisAudiencesElement.vue'
import IdcbisBubblesElement from '../components/elements/idcbis/IdcbisBubblesElement.vue'
import IdcbisAboutElement from '../components/elements/idcbis/IdcbisAboutElement.vue'
import IdcbisContactElement from '../components/elements/idcbis/IdcbisContactElement.vue'
import IdcbisHeroCarouselElement from '../components/elements/idcbis/IdcbisHeroCarouselElement.vue'
import IdcbisChecklistElement from '../components/elements/idcbis/IdcbisChecklistElement.vue'
import IdcbisCardGridElement from '../components/elements/idcbis/IdcbisCardGridElement.vue'
import IdcbisInfoGridElement from '../components/elements/idcbis/IdcbisInfoGridElement.vue'
import IdcbisServiceDetailElement from '../components/elements/idcbis/IdcbisServiceDetailElement.vue'
import IdcbisFaqElement from '../components/elements/idcbis/IdcbisFaqElement.vue'
import IdcbisLinksGridElement from '../components/elements/idcbis/IdcbisLinksGridElement.vue'
import IdcbisHighlightsElement from '../components/elements/idcbis/IdcbisHighlightsElement.vue'
import IdcbisQuienesSomosElement from '../components/elements/idcbis/IdcbisQuienesSomosElement.vue'
import IdcbisDocumentsPageElement from '../components/elements/idcbis/IdcbisDocumentsPageElement.vue'
import IdcbisDocumentsListElement from '../components/elements/idcbis/IdcbisDocumentsListElement.vue'
import IdcbisTeamGridElement from '../components/elements/idcbis/IdcbisTeamGridElement.vue'
import IdcbisExpandingCardsElement from '../components/elements/idcbis/IdcbisExpandingCardsElement.vue'
import IdcbisAnchorNavElement from '../components/elements/idcbis/IdcbisAnchorNavElement.vue'
import IdcbisNewsListElement from '../components/elements/idcbis/IdcbisNewsListElement.vue'
import IdcbisNewsCarouselElement from '../components/elements/idcbis/IdcbisNewsCarouselElement.vue'
import IdcbisNewsPressElement from '../components/elements/idcbis/IdcbisNewsPressElement.vue'
import IdcbisTissueCatalogElement from '../components/elements/idcbis/IdcbisTissueCatalogElement.vue'
import IdcbisDonationsHubElement from '../components/elements/idcbis/IdcbisDonationsHubElement.vue'
import IdcbisResearchCteiElement from '../components/elements/idcbis/IdcbisResearchCteiElement.vue'
import IdcbisResearchGimttycElement from '../components/elements/idcbis/IdcbisResearchGimttycElement.vue'
import IdcbisResearchConsultoriasElement from '../components/elements/idcbis/IdcbisResearchConsultoriasElement.vue'
import IdcbisResearchAlianzasElement from '../components/elements/idcbis/IdcbisResearchAlianzasElement.vue'
import StatsGridElement from '../components/elements/StatsGridElement.vue'
import ProcessTimelineElement from '../components/elements/ProcessTimelineElement.vue'
import AccordionElement from '../components/elements/AccordionElement.vue'
import CtaBannerElement from '../components/elements/CtaBannerElement.vue'
import DualPanelElement from '../components/elements/DualPanelElement.vue'
import SitemapElement from '../components/elements/SitemapElement.vue'

const elementComponents = {
  text: markRaw(TextElement),
  heading: markRaw(HeadingElement),
  html: markRaw(HtmlElement),
  image: markRaw(ImageElement),
  button: markRaw(ButtonElement),
  hero: markRaw(HeroBlockElement),
  card: markRaw(CardElement),
  alert: markRaw(AlertElement),
  badge: markRaw(BadgeElement),
  modal: markRaw(ModalElement),
  form: markRaw(FormElement),
  table: markRaw(TableElement),
  navbar: markRaw(NavbarElement),
  carousel: markRaw(CarouselElement),
  container: markRaw(ContainerElement),
  video: markRaw(VideoElement),
  list: markRaw(ListElement),
  quote: markRaw(QuoteElement),
  spacer: markRaw(SpacerElement),
  divider: markRaw(DividerElement),
  'idcbis-hero': markRaw(IdcbisHeroElement),
  'idcbis-services': markRaw(IdcbisServicesElement),
  'idcbis-stats': markRaw(IdcbisStatsElement),
  'idcbis-audiences': markRaw(IdcbisAudiencesElement),
  'idcbis-bubbles': markRaw(IdcbisBubblesElement),
  'idcbis-about': markRaw(IdcbisAboutElement),
  'idcbis-contact': markRaw(IdcbisContactElement),
  'idcbis-hero-carousel': markRaw(IdcbisHeroCarouselElement),
  'idcbis-checklist': markRaw(IdcbisChecklistElement),
  'idcbis-card-grid': markRaw(IdcbisCardGridElement),
  'idcbis-info-grid': markRaw(IdcbisInfoGridElement),
  'idcbis-service-detail': markRaw(IdcbisServiceDetailElement),
  'idcbis-faq': markRaw(IdcbisFaqElement),
  'idcbis-links': markRaw(IdcbisLinksGridElement),
  'idcbis-highlights': markRaw(IdcbisHighlightsElement),
  'idcbis-quienes-somos': markRaw(IdcbisQuienesSomosElement),
  'idcbis-documents-page': markRaw(IdcbisDocumentsPageElement),
  'idcbis-documents-list': markRaw(IdcbisDocumentsListElement),
  'idcbis-team-grid': markRaw(IdcbisTeamGridElement),
  'idcbis-expanding-cards': markRaw(IdcbisExpandingCardsElement),
  'idcbis-anchor-nav': markRaw(IdcbisAnchorNavElement),
  'idcbis-news-list': markRaw(IdcbisNewsListElement),
  'idcbis-news-carousel': markRaw(IdcbisNewsCarouselElement),
  'idcbis-news-press': markRaw(IdcbisNewsPressElement),
  'idcbis-tissue-catalog': markRaw(IdcbisTissueCatalogElement),
  'idcbis-donations-hub': markRaw(IdcbisDonationsHubElement),
  'idcbis-research-ctei': markRaw(IdcbisResearchCteiElement),
  'idcbis-research-gimttyc': markRaw(IdcbisResearchGimttycElement),
  'idcbis-research-consultorias': markRaw(IdcbisResearchConsultoriasElement),
  'idcbis-research-alianzas': markRaw(IdcbisResearchAlianzasElement),
  'stats-grid': markRaw(StatsGridElement),
  'process-timeline': markRaw(ProcessTimelineElement),
  accordion: markRaw(AccordionElement),
  'cta-banner': markRaw(CtaBannerElement),
  'dual-panel': markRaw(DualPanelElement),
  sitemap: markRaw(SitemapElement),
}

const IDCBIS_BLOCK_TYPES = [
  'idcbis-hero',
  'idcbis-hero-carousel',
  'idcbis-checklist',
  'idcbis-card-grid',
  'idcbis-info-grid',
  'idcbis-services',
  'idcbis-stats',
  'idcbis-audiences',
  'idcbis-bubbles',
  'idcbis-about',
  'idcbis-contact',
  'idcbis-service-detail',
  'idcbis-faq',
  'idcbis-links',
  'idcbis-highlights',
  'idcbis-quienes-somos',
  'idcbis-documents-page',
  'idcbis-documents-list',
  'idcbis-team-grid',
  'idcbis-expanding-cards',
  'idcbis-anchor-nav',
  'idcbis-news-list',
  'idcbis-news-carousel',
  'idcbis-news-press',
  'idcbis-tissue-catalog',
  'idcbis-donations-hub',
  'idcbis-research-ctei',
  'idcbis-research-gimttyc',
  'idcbis-research-consultorias',
  'idcbis-research-alianzas',
]

export function usePageElements() {
  const getComponentType = (type) => elementComponents[type] || elementComponents.text

  const isIdcbisBlock = (type) => IDCBIS_BLOCK_TYPES.includes(type)

  return { elementComponents, getComponentType, isIdcbisBlock, IDCBIS_BLOCK_TYPES }
}
