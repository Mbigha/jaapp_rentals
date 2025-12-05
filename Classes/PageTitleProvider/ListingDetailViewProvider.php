<?php
namespace Jaapp\JaappRentals\PageTitleProvider;

use \TYPO3\CMS\Core\PageTitle\AbstractPageTitleProvider;

class ListingDetailViewProvider extends AbstractPageTitleProvider
{
    /**
     * @param string $title
     */
    public function setTitle(string $title)
    {
        $this->title = $title;
    }
}
